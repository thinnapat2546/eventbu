<?php
namespace App\Services;

class BarcodeService {
    public static function renderSvg(string $code, int $height = 60): string {
        $bars = [];
        $chars = preg_split('//u', strtoupper($code), -1, PREG_SPLIT_NO_EMPTY);
        foreach ($chars as $char) {
            $seed = ord($char) % 5 + 1;
            for ($i = 0; $i < 7; $i++) $bars[] = (($seed + $i) % 2) === 0 ? 2 : 1;
            $bars[] = 1;
        }
        $x = 10;
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="' . (array_sum($bars) * 3 + 40) . '" height="' . ($height + 30) . '">';
        $svg .= '<rect width="100%" height="100%" fill="white"/>';
        foreach ($bars as $i => $w) {
            if ($i % 2 === 0) $svg .= '<rect x="' . $x . '" y="10" width="' . ($w * 3) . '" height="' . $height . '" fill="black"/>';
            $x += $w * 3;
        }
        $svg .= '<text x="50%" y="' . ($height + 24) . '" text-anchor="middle" font-family="Arial" font-size="14">' . htmlspecialchars($code, ENT_QUOTES, 'UTF-8') . '</text>';
        $svg .= '</svg>';
        return $svg;
    }
}
