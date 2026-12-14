<?php

if (! function_exists('fcfa')) {
    /** Formate un montant entier en francs CFA : 12 500 FCFA */
    function fcfa(int|float|null $amount): string
    {
        return number_format((float) $amount, 0, ',', ' ').' FCFA';
    }
}
