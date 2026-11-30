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

namespace UaNormalizer\Normalizer;

use Override;

use function preg_match;
use function preg_replace;
use function str_ireplace;

/**
 * User Agent Normalizer - normalize brand names
 */
final class NormalizeBrandNames implements NormalizerInterface
{
    /**
     * Matches "moto e..." up to the next closing bracket, $1 contains the part to keep.
     *
     * Same result as '/(moto(?:rola)? [egz][^-]+)[^)\/]*\)/i', but without its cubic
     * backtracking (CWE-1333):
     * - first branch: the whole run of non-dash chars, followed by chars up to a ")"
     * - second branch: the run up to its last ")"
     * - third branch: no match here, continue behind the run, since a match starting
     *   later inside the same run would fail as well
     */
    private const string MOTO_REGEX = '/(?|(moto(?:rola)? [egz][^-]++)[^)\/]*+\)|(moto(?:rola)? [egz][^-]+)\)|moto(?:rola)? [egz][^-]++(*SKIP)(*FAIL))/i';

    /**
     * Detects "moto e... -...)".
     *
     * Same result as '/(moto(?:rola)? [egz].+ -)[^)\/]*\)/i', but in linear time (CWE-1333):
     * only the first "moto e" in a line is checked (a later one cannot match if the first
     * does not), and only the first " -" between two brackets/slashes is checked (all of
     * them are followed by the same bracket/slash).
     */
    private const string MOTO_DASH_REGEX = '/^(?>.*?moto(?:rola)? [egz]).(?:[^\n)\/]*+[)\/])*?(?>[^\n)\/]*? -)[^)\/]*+\)/im';

    /** @throws void */
    #[Override]
    public function normalize(string $userAgent): string | null
    {
        $userAgent = str_ireplace(
            ['TECNO TECNO', 'TECNO MOBILE LIMITED TECNO', 'TECNO Mobile'],
            'TECNO',
            $userAgent,
        );

        $userAgent = str_ireplace(
            ['MZ-MEIZU'],
            'MEIZU',
            $userAgent,
        );

        if (
            preg_match(self::MOTO_REGEX, $userAgent)
            && preg_match(self::MOTO_DASH_REGEX, $userAgent)
        ) {
            return $userAgent;
        }

        return preg_replace(self::MOTO_REGEX, '$1)', $userAgent);
    }
}
