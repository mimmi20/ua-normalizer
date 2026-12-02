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
use PHPUnit\Framework\ExpectationFailedException;
use PHPUnit\Framework\TestCase;
use UaNormalizer\Normalizer\RemoveBuild;

final class RemoveBuildTest extends TestCase
{
    private RemoveBuild $normalizer;

    /**
     * Sets up the fixture, for example, open a network connection.
     * This method is called before a test is executed.
     *
     * @throws void
     */
    #[Override]
    protected function setUp(): void
    {
        $this->normalizer = new RemoveBuild();
    }

    /** @throws ExpectationFailedException */
    #[DataProvider(methodName: 'userAgentsDataProvider')]
    public function testShouldNormalize(string $userAgent, string $expected): void
    {
        $found = $this->normalizer->normalize($userAgent);
        self::assertSame($expected, $found);
    }

    /**
     * @return array<int, array<int, string>>
     *
     * @throws void
     */
    public static function userAgentsDataProvider(): array
    {
        return [
            [
                'Mozilla/5.0 (Linux; Android 13; TECNO TECNO KJ6; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/149.0.7827.91 Mobile Safari/537.36 Sapphire/1.11.1',
                'Mozilla/5.0 (Linux; Android 13; TECNO TECNO KJ6; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/149.0.7827.91 Mobile Safari/537.36 Sapphire/1.11.1',
            ],
            [
                'Mozilla/5.0 (Linux; Android 14; moto e15 Build/UUTB34.40-36; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/141.0.7390.97 Mobile Safari/537.36 NSTNWV/3.129.815524762.31release.go',
                'Mozilla/5.0 (Linux; Android 14; moto e15) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/141.0.7390.97 Mobile Safari/537.36 NSTNWV/3.129.815524762.31release.go',
            ],
            [
                'com.google.android.apps.searchlite/961535 (Linux; U; Android 13; de­_DE; 23028RN4DG; Build/TP1A.220624.014; Cronet/126.0.6423.0)',
                'com.google.android.apps.searchlite/961535 (Linux; U; Android 13; de­_DE; 23028RN4DG; Cronet/126.0.6423.0)',
            ],
            [
                'NRC Audio/2.0.0 (nl.nrc.audio; build:29; Android 12; Sdk:31; Manufacturer:samsung; Model: SM-G975F) OkHttp/4.9.3',
                'NRC Audio/2.0.0 (nl.nrc.audio; build:29; Android 12; Sdk:31; Manufacturer:samsung; Model: SM-G975F) OkHttp/4.9.3',
            ],
            [
                'ozilla/5.0 (Linux; U; Android 4.1.2; en-us; HUAWEI G610-C00 Build HuaweiG610-C00) UC AppleWebKit 534.31 (KHTML, like Gecko) Mobile Safari 534.31',
                'ozilla/5.0 (Linux; U; Android 4.1.2; en-us; HUAWEI G610-C00) UC AppleWebKit 534.31 (KHTML, like Gecko) Mobile Safari 534.31',
            ],
            [
                'Mozilla/5.0 (Linux; Android 11; moto g power (2022)) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Mobile Safari/537.36 Chrome-Lighthouse',
                'Mozilla/5.0 (Linux; Android 11; moto g power (2022)) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Mobile Safari/537.36 Chrome-Lighthouse',
            ],
            [
                'Mozilla/5.0 (Windows NT 10.0.16299.98; osmeta 10.3.3308) AppleWebKit/602.1.1 (KHTML, like Gecko) Version/9.0 Safari/602.1.1 osmeta/10.3.3308 Build/3308 [FBAN/FBW;FBAV/140.0.0.232.179;FBBV/83145113;FBDV/WindowsDevice;FBMD/Predator G9-793;FBSN/Windows;FBSV/10.0.16299.125;FBSS/1;FBCR/;FBID/desktop;FBLC/de_DE;FBOP/45;FBRV/0]',
                'Mozilla/5.0 (Windows NT 10.0.16299.98; osmeta 10.3.3308) AppleWebKit/602.1.1 (KHTML, like Gecko) Version/9.0 Safari/602.1.1 osmeta/10.3.3308 [FBAN/FBW;FBAV/140.0.0.232.179;FBBV/83145113;FBDV/WindowsDevice;FBMD/Predator G9-793;FBSN/Windows;FBSV/10.0.16299.125;FBSS/1;FBCR/;FBID/desktop;FBLC/de_DE;FBOP/45;FBRV/0]',
            ],
            [
                'Mozilla/5.0 (Linux; U; Android 4.0.4; de-de; novo7 Build/IML74K; CyanogenMod-9) AppleWebKit/534.30 (KHTML, like Gecko) Version/4.0 Safari/534.30',
                'Mozilla/5.0 (Linux; U; Android 4.0.4; de-de; novo7; CyanogenMod-9) AppleWebKit/534.30 (KHTML, like Gecko) Version/4.0 Safari/534.30',
            ],
            [
                'Mozilla/5.0 (Linux; Android 14; A10 Build/UP1A.231105.001.A1; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/139.0.7258.94 Safari/537.36 GoogleApp/16.31.78.ve.arm64',
                'Mozilla/5.0 (Linux; Android 14; A10) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/139.0.7258.94 Safari/537.36 GoogleApp/16.31.78.ve.arm64',
            ],
            [
                'Kodi/14.2-RC1 (Linux; Android 4.4.3; KFTHWI Build/KTU84M) Android/4.4.3 Sys_CPU/armv7l App_Bitness/32 Version/14.2-RC1-Git:2015-03-11-e7ba06f-dirty',
                'Kodi/14.2-RC1 (Linux; Android 4.4.3; KFTHWI) Android/4.4.3 Sys_CPU/armv7l App_Bitness/32 Version/14.2-RC1-Git:2015-03-11-e7ba06f-dirty',
            ],
            [
                'Mozilla/5.0 (Linux; Android 4.2.1; AMOI N850 Build/JOP40D YunOS/2.1.0-E-20130906.0730) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/19.77.34.5 Mobile Safari/537.36 Tanggula/0.1.0',
                'Mozilla/5.0 (Linux; Android 4.2.1; AMOI N850 YunOS/2.1.0-E-20130906.0730) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/19.77.34.5 Mobile Safari/537.36 Tanggula/0.1.0',
            ],
            [
                'Mozilla/5.0 (Linux; U; Android 2.3.5; zh-cn; BIRD T900 Build/MocorDroid2.3.5) AppleWebKit/533.1 (KHTML, like Gecko) Version/4.0 Mobile Safari/533.1 baiduboxapp/061_2.7.3_diordna_084_023/drps_01_5.3.2_009T DRIB/7300043a/0B83D996383DD1C9ED5A6BC9BC4B0B7C|0',
                'Mozilla/5.0 (Linux; U; Android 2.3.5; zh-cn; BIRD T900 Build/MocorDroid2.3.5) AppleWebKit/533.1 (KHTML, like Gecko) Version/4.0 Mobile Safari/533.1 baiduboxapp/061_2.7.3_diordna_084_023/drps_01_5.3.2_009T DRIB/7300043a/0B83D996383DD1C9ED5A6BC9BC4B0B7C|0',
            ],
            [
                'Mozilla/5.0 (Linux; Android 9; meizu M10 Build/PPR1.180610.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/88.0.4324.93 Mobile Safari/537.36 YandexSearch/7.40 YandexSearchBrowser/7.40',
                'Mozilla/5.0 (Linux; Android 9; meizu M10) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/88.0.4324.93 Mobile Safari/537.36 YandexSearch/7.40 YandexSearchBrowser/7.40',
            ],
            [
                'Mozilla/5.0 (Linux; Android 13; moto g stylus 5G - 2023 Build/T1TGN33.60-55; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/132.0.6834.163 Mobile Safari/537.36',
                'Mozilla/5.0 (Linux; Android 13; moto g stylus 5G - 2023) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/132.0.6834.163 Mobile Safari/537.36',
            ],
            [
                'Mozilla/5.0 (Linux; U; Android 13; octopus Build/R148-16640.61.0; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/148.0.7778.225 Safari/537.36 OPR/99.3.2254.1107',
                'Mozilla/5.0 (Linux; U; Android 13; octopus Build/R148-16640.61.0; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/148.0.7778.225 Safari/537.36 OPR/99.3.2254.1107',
            ],
            [
                'Dalvik/2.1.0 (Linux; U; Android 14; Z2450 Build/MyOS14.0.17_Z2450_EEA)',
                'Dalvik/2.1.0 (Linux; U; Android 14; Z2450 Build/MyOS14.0.17_Z2450_EEA)',
            ],
            [
                'SonyL36h Build/10.3.1.A.2.67 stagefright/1.2 (Linux;Android 4.2.2)',
                'SonyL36h stagefright/1.2 (Linux;Android 4.2.2)',
            ],
            [
                'ChatGPT/1.2026.307 (Android 17; SM-S918B; build 2630717)',
                'ChatGPT/1.2026.307 (Android 17; SM-S918B)',
            ],
            [
                'ReadKit/2.4.0 (Mac OS X Version 10.9.2 (Build 13C64))',
                'ReadKit/2.4.0 (Mac OS X Version 10.9.2 (Build 13C64))',
            ],
            [
                'Mozilla/5.0 (compatible; MSIE 9.0; AOL 9.6; AOLBuild 4340.66; Windows NT 6.0; Trident/5.0; BOIE9;ENUS)',
                'Mozilla/5.0 (compatible; MSIE 9.0; AOL 9.6; AOLBuild 4340.66; Windows NT 6.0; Trident/5.0; BOIE9;ENUS)',
            ],
            [
                'Mozilla/5.0 (iPhone; CPU iPhone OS 12_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) WorxWeb/18.11.5(build 18.11.5.4) Mobile/16B92 Safari/605.1<tabid-F3D1C4D0-C475-4EFA-AFC9-9E4FA70B94AD>',
                'Mozilla/5.0 (iPhone; CPU iPhone OS 12_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) WorxWeb/18.11.5(build 18.11.5.4) Mobile/16B92 Safari/605.1<tabid-F3D1C4D0-C475-4EFA-AFC9-9E4FA70B94AD>',
            ],
            [
                'Reddit/Version 2.6.0/Build 200033/iOS Version 10.0.2 (Build 14A456)',
                'Reddit/Version 2.6.0/Build 200033/iOS Version 10.0.2 (Build 14A456)',
            ],
            [
                'Fancy Cloud Music 1.4 build 2 (iPhone; iPhone OS 9.2.1; en_US)',
                'Fancy Cloud Music 1.4-p2 (iPhone; iPhone OS 9.2.1; en_US)',
            ],
            [
                'Podimo/1.11.3 build 121/iOS 13.3',
                'Podimo/1.11.3-p121/iOS 13.3',
            ],
            [
                'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1; WOW64; Trident/4.0; GTB7.1; SLCC2; .NET CLR 2.0.50727; .NET CLR 3.5.30729; .NET CLR 3.0.30729; Media Center PC 6.0; CPDTDF; BRI/1; .NET4.0C; SiteKiosk 7.8 Build 328)',
                'Mozilla/4.0 (compatible; MSIE 8.0; Windows NT 6.1; WOW64; Trident/4.0; GTB7.1; SLCC2; .NET CLR 2.0.50727; .NET CLR 3.5.30729; .NET CLR 3.0.30729; Media Center PC 6.0; CPDTDF; BRI/1; .NET4.0C; SiteKiosk 7.8-p328)',
            ],
            [
                'Mozilla 5.0 (Linux; U; Android 2.3.5; zh-cn; Lenovo A288t Build MocorDroid2.3.5) UC AppleWebKit 534.31 (KHTML, like Gecko) Mobile Safari 534.31',
                'Mozilla 5.0 (Linux; U; Android 2.3.5; zh-cn; Lenovo A288t MocorDroid2.3.5) UC AppleWebKit 534.31 (KHTML, like Gecko) Mobile Safari 534.31',
            ],
            [
                'Mozilla/5.0 (PS4; Leanback Shell) AppleWebKit/537.22 (KHTML, like Gecko) Chrome/25.0.1364.70 LeanbackShell/2.3D Gold build cf8a43c-2016329 Safari/537.22 Sony Playstation4/ (PS4,, en, US)',
                'Mozilla/5.0 (PS4; Leanback Shell) AppleWebKit/537.22 (KHTML, like Gecko) Chrome/25.0.1364.70 LeanbackShell/2.3D Gold Safari/537.22 Sony Playstation4/ (PS4,, en, US)',
            ],
            [
                'ChatGPT/1.2024.345 (Windows_NT 10.0.19045; x86_64; build ) Electron/33.0.2 Chrome/130.0.6723.59',
                'ChatGPT/1.2024.345 (Windows_NT 10.0.19045; x86_64; build ) Electron/33.0.2 Chrome/130.0.6723.59',
            ],
            [
                'Lynx/1.025 (CP/Build 16-bit)',
                'Lynx/1.025 (CP/Build 16-bit)',
            ],
            [
                'Mozilla/3.0 (WorldGate Gazelle 3.5.1 build 11; FreeBSD2.2.8-STABLE)',
                'Mozilla/3.0 (WorldGate Gazelle 3.5.1-p11; FreeBSD2.2.8-STABLE)',
            ],
            [
                'OSSProxy 1.3.337.341 (Build 337.341 Win32 en-us)(Aug 18 2014 15:38:14)',
                'OSSProxy 1.3.337.341 (Build 337.341 Win32 en-us)(Aug 18 2014 15:38:14)',
            ],
            [
                'Mozilla/4.0 (compatible; Debris Visual Art/build 42 Win32)',
                'Mozilla/4.0 (compatible; Debris Visual Art/build 42 Win32)',
            ],
            [
                'Mozilla/4.75 [en]C-CCK-MCD LBNL V4.75 Build 1  (WinNT; U)',
                'Mozilla/4.75 [en]C-CCK-MCD LBNL V4.75-p1  (WinNT; U)',
            ],
            [
                'Mozilla/4.72 [en]C-CCK-MCD US Airways Intranet - Build Date - [04-15-2000]-E  (Win95; U)',
                'Mozilla/4.72 [en]C-CCK-MCD US Airways Intranet -(Win95; U)',
            ],
            [
                'Podimo/1.20.1 build 148/Android 29',
                'Podimo/1.20.1-p148/Android API 29',
            ],
            [
                'Mozilla/5.0 (Linux; GoogleTV 4.0.4; <Build Tag>) AppleWebKit/534.24 (KHTML, like Gecko) Chrome/11.0.696.77 Safari/534.24',
                'Mozilla/5.0 (Linux; GoogleTV 4.0.4; <Build Tag>) AppleWebKit/534.24 (KHTML, like Gecko) Chrome/11.0.696.77 Safari/534.24',
            ],
            [
                'Beamer 2.1 (build Nov 25 2002 18:41:50)',
                'Beamer 2.1 (build Nov 25 2002 18:41:50)',
            ],
            [
                'Ad Muncher v4.73 Beta Build 31306/2649',
                'Ad Muncher v4.73-p31306/2649',
            ],
            [
                'Ad Muncher v4.53 Build 9408 *BETA*',
                'Ad Muncher v4.53-p9408 *BETA*',
            ],
            [
                'DynDNS Updater - Version 3.1.0 (Build 15)',
                'DynDNS Updater - Version 3.1.0 (Build 15)',
            ],
            [
                'Rubicon Core 1.5.0dev [Build 46; Thu, 23 Dec 2010 19:46:23 GMT]',
                'Rubicon Core 1.5.0dev [Build 46; Thu, 23 Dec 2010 19:46:23 GMT]',
            ],
            [
                '12345 MRA 5.7 (build 03790);',
                '12345 MRA 5.7 (build 03790);',
            ],
            [
                'Mozilla/5.0 (Linux; U; Android 16; en; Z2581 Build/MyOS16.0.1_Z2581_GEN_KE_V) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/110.0.0.0 Mobile Safari/537.36,gzip(gfe);GoogleHypersonic',
                'Mozilla/5.0 (Linux; U; Android 16; en; Z2581 Build/MyOS16.0.1_Z2581_GEN_KE_V) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/110.0.0.0 Mobile Safari/537.36,gzip(gfe);GoogleHypersonic',
            ],
            [
                'Mozilla/5.0 (Linux; Android 14; Z2450 Build/UP1A.231005.007; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 /App/JOKERBET/1.0.12/102/Google/ZTE/EEA_P963F65/P963F65:14/UP1A.231005.007/20260511.101419:user/release-keys/14/MyOS14.0.20_Z2450_EEA/UP1A.231005.007/ZTE/Z2450/2015/31dbRWFjEM2DBTVP1t9v0K',
                'Mozilla/5.0 (Linux; Android 14; Z2450) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 /App/JOKERBET/1.0.12/102/Google/ZTE/EEA_P963F65/P963F65:14/UP1A.231005.007/20260511.101419:user/release-keys/14/MyOS14.0.20_Z2450_EEA/UP1A.231005.007/ZTE/Z2450/2015/31dbRWFjEM2DBTVP1t9v0K',
            ],
            [
                'Podimo/1.11.3 build 91/Android 28',
                'Podimo/1.11.3-p91/Android API 28',
            ],
        ];
    }
}
