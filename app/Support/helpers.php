<?php

if (! function_exists('fcfa')) {
    /** Formate un montant entier en francs CFA : 12 500 FCFA */
    function fcfa(int|float|null $amount): string
    {
        return number_format((float) $amount, 0, ',', ' ').' FCFA';
    }
}

if (! function_exists('phone_ci')) {
    /** Normalise un numéro ivoirien : 0707080910 → +225 07 07 08 09 10. Laisse les autres indicatifs tels quels. */
    function phone_ci(?string $raw): ?string
    {
        if (! $raw || ! trim($raw)) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $raw);
        if (str_starts_with($digits, '225') && strlen($digits) === 13) {
            $digits = substr($digits, 3);
        } elseif (str_starts_with(trim($raw), '+')) {
            return '+'.$digits;
        }

        return strlen($digits) === 10 ? '+225 '.trim(chunk_split($digits, 2, ' ')) : $raw;
    }
}

if (! function_exists('wa_link')) {
    /** Lien WhatsApp à partir d'un numéro (+225 par défaut). */
    function wa_link(?string $phone): ?string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);
        if (! $digits) {
            return null;
        }

        return 'https://wa.me/'.(strlen($digits) === 10 ? '225'.$digits : $digits);
    }
}
