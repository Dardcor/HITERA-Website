<?php

use App\Support\HiteraFormat;

if (! function_exists('t')) {
    /**
     * Padanan t(key, locale) di src/lib/translations.ts:
     * bahasa aktif -> fallback bahasa Indonesia -> kunci itu sendiri.
     */
    function t(string $key): string
    {
        $locale = app()->getLocale();
        $value = trans("hitera.{$key}", [], $locale);

        if ($value === "hitera.{$key}" && $locale !== 'id') {
            $value = trans("hitera.{$key}", [], 'id');
        }

        return $value === "hitera.{$key}" ? $key : $value;
    }
}

if (! function_exists('rupiah')) {
    function rupiah(int|float|string $angka): string
    {
        return HiteraFormat::rupiah($angka);
    }
}
