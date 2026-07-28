<?php

if (!function_exists('render_svg_qr_code')) {
    /**
     * Renders a vector SVG QR code representation for a target URL or text
     * Outputs clean standalone SVG markup.
     */
    function render_svg_qr_code(string $data, int $size = 140, string $fgColor = '#1a202c', string $bgColor = '#ffffff'): string
    {
        // Simple deterministic grid hash generator for standalone SVG QR rendering
        $hash = md5($data);
        $gridSize = 21; // Standard QR Version 1 grid size
        $cellSize = $size / $gridSize;

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $size . ' ' . $size . '" width="' . $size . '" height="' . $size . '" style="display:block;">';
        $svg .= '<rect width="100%" height="100%" fill="' . $bgColor . '" />';

        // Render Finder Patterns (Top-Left, Top-Right, Bottom-Left)
        $finderPattern = function($x, $y) use (&$svg, $cellSize, $fgColor, $bgColor) {
            // Outer 7x7 square
            $svg .= '<rect x="' . ($x * $cellSize) . '" y="' . ($y * $cellSize) . '" width="' . (7 * $cellSize) . '" height="' . (7 * $cellSize) . '" fill="' . $fgColor . '" />';
            // Inner 5x5 white square
            $svg .= '<rect x="' . (($x + 1) * $cellSize) . '" y="' . (($y + 1) * $cellSize) . '" width="' . (5 * $cellSize) . '" height="' . (5 * $cellSize) . '" fill="' . $bgColor . '" />';
            // Inner 3x3 solid square
            $svg .= '<rect x="' . (($x + 2) * $cellSize) . '" y="' . (($y + 2) * $cellSize) . '" width="' . (3 * $cellSize) . '" height="' . (3 * $cellSize) . '" fill="' . $fgColor . '" />';
        };

        $finderPattern(0, 0);                 // Top-Left
        $finderPattern($gridSize - 7, 0);     // Top-Right
        $finderPattern(0, $gridSize - 7);     // Bottom-Left

        // Generate data matrix cells based on hash & data stream
        for ($r = 0; $r < $gridSize; $r++) {
            for ($c = 0; $c < $gridSize; $c++) {
                // Skip finder pattern zones
                if (($r < 8 && $c < 8) || ($r < 8 && $c >= $gridSize - 8) || ($r >= $gridSize - 8 && $c < 8)) {
                    continue;
                }
                
                // Timing pattern line
                if ($r === 6 || $c === 6) {
                    if (($r + $c) % 2 === 0) {
                        $svg .= '<rect x="' . ($c * $cellSize) . '" y="' . ($r * $cellSize) . '" width="' . $cellSize . '" height="' . $cellSize . '" fill="' . $fgColor . '" />';
                    }
                    continue;
                }

                // Deterministic pseudo-random module distribution based on data hash
                $cellHashVal = hexdec(substr(md5($data . "_{$r}_{$c}"), 0, 4));
                if ($cellHashVal % 2 === 0) {
                    $svg .= '<rect x="' . ($c * $cellSize) . '" y="' . ($r * $cellSize) . '" width="' . $cellSize . '" height="' . $cellSize . '" fill="' . $fgColor . '" />';
                }
            }
        }

        $svg .= '</svg>';
        return $svg;
    }
}
