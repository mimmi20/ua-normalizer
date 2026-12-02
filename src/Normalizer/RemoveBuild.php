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

use function preg_replace;

/**
 * User Agent Normalizer - removes build version from user agent
 */
final class RemoveBuild implements NormalizerInterface
{
    /**
     * Patterns and their replacements, applied in order.
     *
     * The patterns are written to avoid inefficient backtracking (CWE-1333):
     * - "(?:;|(?<![ ;])) ++" and "(?<![0-9])[0-9]++" never start a match inside a run of
     *   spaces or digits, as such a match would fail exactly like the one starting at the
     *   beginning of the run
     * - "(*SKIP)(*FAIL)" continues behind a segment without the searched token, instead of
     *   scanning that segment again for every following "build" token
     */
    private const array REPLACEMENTS = [
        '/(?:;|(?<![ ;])) ++(?<!aol)(?:build|bulid)\/(?!mocordroid|yunos|nook|aliyunos|manufacturer|r\d+|myos)[^)(\/]+(; cronet| \[fban|; cyanogenmod| yunos|; windows| stagefright)/i' => '$1',
        '/(?:;|(?<![ ;])) ++(?<!aol)(?:build|bulid)\/(?!mocordroid|yunos|nook|aliyunos|manufacturer|r\d+|myos)[^)(\/]+/i' => '',
        '/(?<![0-9])([0-9]++) *((?:beta )?(?<!aol)(?:build|bulid)) (?![0-9]{1,2}[a-z][0-9]{1,3})([0-9.]+)/i' => '$1-p$3',
        '/((?<!aol)(?:build|bulid)) [^)(]*(safari\/|mocordroid)|(?<!aol)(?:build|bulid) [^)(]*+(*SKIP)(*FAIL)/i' => '$2',
        '/(?:;|(?<![ ;])) ++(?<!aol)(?:build|bulid) (?![0-9]{1,2}[a-z][0-9]{1,3})([^)(\/]+)/i' => '',
    ];

    /** @throws void */
    #[Override]
    public function normalize(string $userAgent): string | null
    {
        $userAgent = preg_replace('/(build \d+\/)android (\d+)/i', '$1Android API $2', $userAgent);

        if ($userAgent === null) {
            return null;
        }

        foreach (self::REPLACEMENTS as $pattern => $replacement) {
            $userAgent = preg_replace($pattern, $replacement, $userAgent);

            if ($userAgent === null) {
                return null;
            }
        }

        return $userAgent;
    }
}
