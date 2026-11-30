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
use function sprintf;
use function str_contains;
use function str_replace;

/**
 * User Agent Normalizer - removes locale information from user agent
 */
final class RemoveLocale implements NormalizerInterface
{
    private const string REGEX = '/(?P<prefix>[,;] ?)(?P<lang>a[defgilmoqrstuwxz]|b[abdefghijlmnoqrstvwyz]|chr|c[acdfghiklmnorsuvwxyz]|deu|d[aejkmoz]|eng|e[ceghlnrstu]|f[aijkmor]|g[abdefghilmnpqrstuwy]|haw|h[deikmnrtuy]|i[delmnoqrstw]|j[aemop]|k[aeghikmnoprwyz]|l[abcgikrstuvy]|m[acdefghklmnopqrstuvwxyz]|n[a-cefgilopruz]|om|p[aefghklmnrstwy]|qa|r[eosuw]|s[co](?!-[0-9]{2}[a-z])|sm(?!-r[0-9]{3})|s[abdeghijklnqrstvxyz]|t[acdfghjklmnortvwz]|u[agkmsyz]|v[aceginu]|w[fs]|xx|y[ety]|zh-han[st]|z[ahmwz])?(?P<state>[-_]r?-?[a-z0-9.]{1,3})?(?P<utf>\.utf8|\.big5)?(?:(?P<b>\b-?)(?!:))?(?P<end> ?[,;)])/i';

    /** @throws void */
    #[Override]
    public function normalize(string $userAgent): string | null
    {
        if (str_contains($userAgent, 'ca-crawler') || str_contains($userAgent, 'fr-crawler')) {
            return $userAgent;
        }

        $userAgent = preg_replace(
            [
                // "(?<! ) ++" never starts a match inside a run of spaces (CWE-1333)
                '/(?<! ) ++zh_CN_#Hans[,;]/i',
                '/(?<! ) ++xx[,;]/i',
                '/(?<! ) ++\-[,;]/i',
                '/ %lang2%[,;]/i',
                '/ en_GB[,;]/i',
                '/,?,? en, US/i',
            ],
            '',
            str_replace(';;', ';', $userAgent),
        );

        if ($userAgent === null || $userAgent === '') {
            return $userAgent;
        }

        $hasLocale = preg_match(self::REGEX, $userAgent, $matches);

        if ($hasLocale === false) {
            return null;
        }

        if ($hasLocale === 0) {
            return $userAgent;
        }

        $replacement = str_replace(
            ['; )', '; -;', '; ;', ';;', '; ,', ';  ;'],
            [')', ';', ';', ';', ';', ';'],
            sprintf('%s%s%s%s', $matches['prefix'], $matches['utf'], $matches['b'], $matches['end']),
        );

        return preg_replace(self::REGEX, $replacement, $userAgent);
    }
}
