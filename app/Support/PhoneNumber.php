<?php

namespace App\Support;

class PhoneNumber
{
    public static function normalize(?string $phone): ?string
    {
        if (!$phone) {
            return $phone;
        }

        // On enlève espaces, tirets, parenthèses, points
        $phone = preg_replace('/[\s\-\(\)\.]/', '', $phone);

        // Déjà bon : +237690123456
        if (str_starts_with($phone, '+237')) {
            return $phone;
        }

        // 00237690123456 -> +237690123456
        if (str_starts_with($phone, '00237')) {
            return '+' . substr($phone, 2);
        }

        // 237690123456 -> +237690123456
        if (str_starts_with($phone, '237')) {
            return '+' . $phone;
        }

        // 0690123456 -> +237690123456
        if (str_starts_with($phone, '0')) {
            $phone = substr($phone, 1);
        }

        // 690123456 -> +237690123456
        if (strlen($phone) === 9 && str_starts_with($phone, '6')) {
            return '+237' . $phone;
        }

        return $phone;
    }
}
