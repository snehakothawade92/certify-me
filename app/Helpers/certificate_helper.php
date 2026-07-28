<?php

if (!function_exists('generate_unique_certificate_id')) {
    /**
     * Generates a unique, collision-resistant Certificate ID
     * Format: CRT-YYYY-XXXX-XXXX
     */
    function generate_unique_certificate_id(string $prefix = 'CRT'): string
    {
        $year = date('Y');
        $randomBytes = random_bytes(4);
        $hex = strtoupper(bin2hex($randomBytes));
        $part1 = substr($hex, 0, 4);
        $part2 = substr($hex, 4, 4);

        return "{$prefix}-{$year}-{$part1}-{$part2}";
    }
}

if (!function_exists('format_certificate_date')) {
    /**
     * Format raw date strings into elegant long form (e.g., July 24, 2026)
     */
    function format_certificate_date(?string $dateStr): string
    {
        if (empty($dateStr)) {
            return 'N/A';
        }
        $timestamp = strtotime($dateStr);
        return $timestamp ? date('F j, Y', $timestamp) : $dateStr;
    }
}

if (!function_exists('generate_verification_url')) {
    /**
     * Generate canonical verification URL for a given Certificate ID
     */
    function generate_verification_url(string $certificateId, ?string $baseUrl = null): string
    {
        $base = $baseUrl ?: (function_exists('base_url') ? base_url() : 'http://localhost:8080/');
        return rtrim($base, '/') . '/verify/' . urlencode($certificateId);
    }
}
