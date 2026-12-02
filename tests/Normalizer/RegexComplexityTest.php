<?php

/**
 * This file is part of the ua-normalizer package.
 *
 * Copyright (c) 2015-2026, Thomas Mueller <mimmi20@live.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types = 1);

namespace UaNormalizerTest\Normalizer;

use Override;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;
use UaNormalizer\Normalizer\Exception\Exception;
use UaNormalizer\Normalizer\NormalizeBrandNames;
use UaNormalizer\Normalizer\NormalizerInterface;
use UaNormalizer\Normalizer\RemoveBabelFish;
use UaNormalizer\Normalizer\RemoveBuild;
use UaNormalizer\Normalizer\RemoveHexCode;
use UaNormalizer\Normalizer\RemoveLocale;
use UaNormalizer\Normalizer\RemoveX11;

use function hrtime;
use function ini_get;
use function ini_set;
use function intdiv;
use function sprintf;
use function str_repeat;

/**
 * Regression tests for inefficient regular expression complexity (CWE-1333, ReDoS).
 *
 * Every input below took between one second and several minutes with the former regular
 * expressions, the fixed ones need a few milliseconds. The tests run with and without the
 * PCRE JIT, as PHP falls back to the much slower interpreter if the JIT is not available.
 *
 * Disabling the JIT with ini_set() only affects patterns compiled afterwards: a pattern that
 * is already in PHP's PCRE cache keeps using the JIT. Therefore the tests without JIT run in
 * a separate process, where none of the patterns has been compiled yet.
 */
final class RegexComplexityTest extends TestCase
{
    /**
     * input length for the quadratic cases, long enough that the former expressions miss the
     * budget by factor 4 or more
     */
    private const int LENGTH = 65536;

    /**
     * input length for the cubic and the strongly quadratic cases, which would otherwise run for
     * hours if the vulnerability is reintroduced
     */
    private const int SHORT_LENGTH = 8192;

    /** time budget in seconds for normalizing one of the inputs */
    private const float BUDGET = 0.25;

    private string | false $backtrackLimit = false;

    /** @throws void */
    #[Override]
    protected function setUp(): void
    {
        $this->backtrackLimit = ini_get('pcre.backtrack_limit');
    }

    /** @throws void */
    #[Override]
    protected function tearDown(): void
    {
        if ($this->backtrackLimit === false) {
            return;
        }

        ini_set('pcre.backtrack_limit', $this->backtrackLimit);
    }

    /**
     * @throws ExpectationFailedException
     * @throws Exception
     */
    #[DataProvider(methodName: 'maliciousUserAgentsDataProvider')]
    public function testNormalizesMaliciousInputInLinearTime(
        NormalizerInterface $normalizer,
        string $userAgent,
        string $expected,
    ): void {
        $this->assertNormalizesInTime($normalizer, $userAgent, $expected);
    }

    /**
     * @throws ExpectationFailedException
     * @throws Exception
     */
    #[DataProvider(methodName: 'maliciousUserAgentsDataProvider')]
    #[RunInSeparateProcess]
    #[PreserveGlobalState(enabled: false)]
    public function testNormalizesMaliciousInputInLinearTimeWithoutJit(
        NormalizerInterface $normalizer,
        string $userAgent,
        string $expected,
    ): void {
        ini_set('pcre.jit', '0');

        self::assertSame('0', ini_get('pcre.jit'));

        $this->assertNormalizesInTime($normalizer, $userAgent, $expected);
    }

    /**
     * @return array<string, array{NormalizerInterface, string, string}>
     *
     * @throws void
     */
    public static function maliciousUserAgentsDataProvider(): array
    {
        return [
            // cubic: many "moto e" starts, each splitting the run between two overlapping quantifiers
            'brand names: repeated "moto e"' => [
                new NormalizeBrandNames(),
                str_repeat('moto ea', intdiv(self::SHORT_LENGTH, 7)) . '-/)',
                str_repeat('moto ea', intdiv(self::SHORT_LENGTH, 7)) . '-/)',
            ],
            'brand names: repeated " -"' => [
                new NormalizeBrandNames(),
                'moto ea)' . str_repeat(' -a', intdiv(self::LENGTH, 3)) . '/)',
                'moto ea)' . str_repeat(' -a', intdiv(self::LENGTH, 3)) . '/)',
            ],
            'build: long run of digits' => [
                new RemoveBuild(),
                str_repeat('1', self::SHORT_LENGTH) . 'x build',
                str_repeat('1', self::SHORT_LENGTH) . 'x build',
            ],
            'build: long run of spaces' => [
                new RemoveBuild(),
                str_repeat(' ', self::SHORT_LENGTH) . 'build',
                str_repeat(' ', self::SHORT_LENGTH) . 'build',
            ],
            'build: repeated "build " without "safari/"' => [
                new RemoveBuild(),
                str_repeat('build ', intdiv(self::LENGTH, 6)) . 'safari',
                'build',
            ],
            'hex code: long run of backslashes' => [
                new RemoveHexCode(),
                str_repeat('\\', self::LENGTH) . 'ax',
                str_repeat('\\', self::LENGTH) . 'ax',
            ],
            'babelfish: long run of spaces' => [
                new RemoveBabelFish(),
                str_repeat(' ', self::LENGTH) . 'a(via babelfish.yahoo.com)',
                str_repeat(' ', self::LENGTH) . 'a',
            ],
            'locale: long run of spaces before "x"' => [
                new RemoveLocale(),
                str_repeat(' ', self::LENGTH) . 'xy,',
                str_repeat(' ', self::LENGTH) . 'xy,',
            ],
            'locale: long run of spaces before "-"' => [
                new RemoveLocale(),
                str_repeat(' ', self::LENGTH) . '-a,',
                str_repeat(' ', self::LENGTH) . '-a,',
            ],
        ];
    }

    /**
     * @throws ExpectationFailedException
     * @throws Exception
     */
    #[DataProvider(methodName: 'normalizersDataProvider')]
    public function testReturnsNullIfTheRegularExpressionFails(NormalizerInterface $normalizer): void
    {
        ini_set('pcre.backtrack_limit', '1');

        self::assertNull(
            $normalizer->normalize(
                'Mozilla/5.0 (X11; Linux; U; en-us; xx; Build/ABC) AppleWebKit/537.36',
            ),
        );
    }

    /**
     * @return array<string, array{NormalizerInterface}>
     *
     * @throws void
     */
    public static function normalizersDataProvider(): array
    {
        return [
            'build' => [new RemoveBuild()],
            'locale' => [new RemoveLocale()],
            'x11' => [new RemoveX11()],
        ];
    }

    /**
     * @throws ExpectationFailedException
     * @throws Exception
     */
    private function assertNormalizesInTime(
        NormalizerInterface $normalizer,
        string $userAgent,
        string $expected,
    ): void {
        $start    = hrtime(as_number: true);
        $found    = $normalizer->normalize($userAgent);
        $duration = (hrtime(as_number: true) - $start) / 1e9;

        self::assertSame($expected, $found);
        self::assertLessThan(
            self::BUDGET,
            $duration,
            sprintf(
                'normalizing took %.3f seconds, the regular expression is vulnerable to ReDoS',
                $duration,
            ),
        );
    }
}
