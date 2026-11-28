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
    /** @throws void */
    #[Override]
    public function normalize(string $userAgent): string | null
    {
        $userAgent = preg_replace(
            '/;? +(?<!aol)(?:build|bulid)\/(?!mocordroid|yunos|nook|aliyunos|manufacturer|r\d+|myos)[^)(\/]+(; cronet| \[fban|; cyanogenmod| yunos|; windows| stagefright)/i',
            '$1',
            $userAgent,
        );

        $userAgent = preg_replace(
            '/;? +(?<!aol)(?:build|bulid)\/(?!mocordroid|yunos|nook|aliyunos|manufacturer|r\d+|myos)[^)(\/]+/i',
            '',
            (string) $userAgent,
        );

        $userAgent = preg_replace(
            '/([0-9]+) *((?:beta )?(?<!aol)(?:build|bulid)) (?![0-9]{1,2}[a-z][0-9]{1,3})([0-9.]+)/i',
            '$1-p$3',
            (string) $userAgent,
        );

        $userAgent = preg_replace(
            '/((?<!aol)(?:build|bulid)) [^)(]*(safari\/|mocordroid)/i',
            '$2',
            (string) $userAgent,
        );

        return preg_replace(
            '/;? +(?<!aol)(?:build|bulid) (?![0-9]{1,2}[a-z][0-9]{1,3})([^)(\/]+)/i',
            '',
            (string) $userAgent,
        );
    }
}
