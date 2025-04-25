<?php

namespace App\Helpers;

class ClientHelper
{
    // Generate a valid Australian ABN (11 digits with checksum)
    public static function generateValidABN(): string
    {
        $weights = [10, 1, 3, 5, 7, 9, 11, 13, 15, 17, 19];
        $abn = [];

        // Start with 9 random digits
        for ($i = 0; $i < 9; $i++) {
            $abn[] = rand(0, 9);
        }

        // Placeholder for first two digits
        array_unshift($abn, 0, 0);
        $abn[0] -= 1;

        $sum = array_sum(array_map(fn($val, $w) => $val * $w, $abn, $weights));
        $remainder = $sum % 89;
        $diff = 89 - $remainder;

        $abn[0] = (int) substr($diff, 0, 1);
        $abn[1] = (int) substr($diff, 1, 1);

        return implode('', $abn);
    }

    // Generate a placeholder logo URL from company name
    public static function generateLogoUrl(string $companyName): string
    {
        return 'https://ui-avatars.com/api/?name=' . urlencode($companyName);
    }

    // Generate a slug-based domain email
    public static function generateCompanyEmail(string $companyName): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $companyName));
        return "info@{$slug}.com.au";
    }

    // Generate a slug-based domain
    public static function generateCompanyDomain(string $companyName): string
    {
        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $companyName));
        return "https://{$slug}.com.au";
    }
}
