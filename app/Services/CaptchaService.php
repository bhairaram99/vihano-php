<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class CaptchaService
{
    public const SESSION_KEY = '_vihaan_captcha_code';

    public static function generate(): array
    {
        // 5 character uppercase alphanumeric, excluding confusing chars like 0, O, 1, I
        $chars = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';
        $code = '';
        for ($i = 0; $i < 5; $i++) {
            $code .= $chars[random_int(0, strlen($chars) - 1)];
        }

        Session::put(self::SESSION_KEY, $code);

        // Render high-contrast SVG captcha image
        $width = 160;
        $height = 48;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="'.$width.'" height="'.$height.'" viewBox="0 0 '.$width.' '.$height.'">';
        $svg .= '<defs>';
        $svg .= '<linearGradient id="g" x1="0%" y1="0%" x2="100%" y2="100%">';
        $svg .= '<stop offset="0%" stop-color="#0f172a"/>';
        $svg .= '<stop offset="100%" stop-color="#1e293b"/>';
        $svg .= '</linearGradient>';
        $svg .= '</defs>';
        $svg .= '<rect width="100%" height="100%" fill="url(#g)" rx="6"/>';

        // Background noise lines
        for ($i = 0; $i < 6; $i++) {
            $x1 = random_int(0, $width);
            $y1 = random_int(0, $height);
            $x2 = random_int(0, $width);
            $y2 = random_int(0, $height);
            $opacity = random_int(20, 50) / 100;
            $svg .= '<line x1="'.$x1.'" y1="'.$y1.'" x2="'.$x2.'" y2="'.$y2.'" stroke="#38bdf8" stroke-width="1.5" stroke-opacity="'.$opacity.'"/>';
        }

        // Draw characters with slight rotation
        $colors = ['#38bdf8', '#fbbf24', '#34d399', '#f472b6', '#a78bfa', '#60a5fa'];
        for ($i = 0; $i < 5; $i++) {
            $char = $code[$i];
            $color = $colors[$i % count($colors)];
            $x = 22 + ($i * 26);
            $y = 33 + random_int(-3, 3);
            $rot = random_int(-15, 15);
            $svg .= '<text x="'.$x.'" y="'.$y.'" fill="'.$color.'" font-family="monospace, sans-serif" font-weight="bold" font-size="24" transform="rotate('.$rot.' '.$x.' '.$y.')">'.$char.'</text>';
        }

        $svg .= '</svg>';

        return [
            'image' => 'data:image/svg+xml;base64,' . base64_encode($svg),
            'key' => Str::random(16),
        ];
    }

    public static function verify(?string $input): bool
    {
        if (empty($input)) {
            return false;
        }

        $expected = Session::get(self::SESSION_KEY);
        if (!$expected) {
            return false;
        }

        $isValid = strtoupper(trim($input)) === strtoupper($expected);

        // Invalidate used captcha
        Session::forget(self::SESSION_KEY);

        return $isValid;
    }
}
