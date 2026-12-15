<?php

namespace App\Support;

use Carbon\Carbon;
use Carbon\CarbonInterface;

/**
 * Padanan src/lib/utils.ts versi Next.js.
 * Semua tanggal dihitung dalam zona Asia/Jakarta (WIB), sama seperti nowWIB()/hariIni().
 */
class HiteraFormat
{
    public const TIMEZONE = 'Asia/Jakarta';

    /** Locale Carbon per kode bahasa HITERA. */
    public const CARBON_LOCALES = [
        'id' => 'id',
        'en' => 'en',
        'ms' => 'ms',
        'ja' => 'ja',
        'zh' => 'zh_CN',
    ];

    public static function nowWib(): Carbon
    {
        return Carbon::now(self::TIMEZONE);
    }

    public static function hariIni(): string
    {
        return self::nowWib()->format('Y-m-d');
    }

    public static function tambahHari(string $tanggal, int $jumlah): string
    {
        return Carbon::parse($tanggal, self::TIMEZONE)->addDays($jumlah)->format('Y-m-d');
    }

    /** Intl.NumberFormat('id-ID', IDR, 0 desimal): "Rp 1.500.000", negatif "-Rp 5.000". */
    public static function rupiah(int|float|string $angka): string
    {
        $nilai = (float) $angka;
        $tanda = $nilai < 0 ? '-' : '';

        return $tanda.'Rp '.number_format(abs($nilai), 0, ',', '.');
    }

    private static function carbonLocale(?string $locale): string
    {
        return self::CARBON_LOCALES[$locale ?? app()->getLocale()] ?? 'id';
    }

    /** formatTanggalID: 'EEEE, d MMMM yyyy' (date-fns) -> "Senin, 15 Desember 2026". */
    public static function tanggalPanjang(string|CarbonInterface $tanggal, ?string $locale = null): string
    {
        return self::parse($tanggal)->locale(self::carbonLocale($locale))->isoFormat('dddd, D MMMM YYYY');
    }

    /** formatTanggalGroup: 'd MMMM yyyy'. */
    public static function tanggalGroup(string|CarbonInterface $tanggal, ?string $locale = null): string
    {
        return self::parse($tanggal)->locale(self::carbonLocale($locale))->isoFormat('D MMMM YYYY');
    }

    /** formatTanggalSingkat: 'd MMM'. */
    public static function tanggalSingkat(string|CarbonInterface $tanggal, ?string $locale = null): string
    {
        return self::parse($tanggal)->locale(self::carbonLocale($locale))->isoFormat('D MMM');
    }

    /** 'HH:mm - d MMM yyyy' dalam WIB, seperti formatWaktu di beberapa halaman. */
    public static function waktu(CarbonInterface $waktu, ?string $locale = null): string
    {
        return $waktu->copy()->setTimezone(self::TIMEZONE)
            ->locale(self::carbonLocale($locale))
            ->isoFormat('HH:mm - D MMM YYYY');
    }

    /** TransaksiCard: "HH:mm - d MMM yyyy" dengan locale id-ID tetap. */
    public static function waktuTransaksi(CarbonInterface $waktu): string
    {
        return self::waktu($waktu, 'id');
    }

    /** Halaman notifikasi: 'HH:mm - dd MMMM yyyy' locale id. */
    public static function waktuNotifikasi(CarbonInterface $waktu): string
    {
        return $waktu->copy()->setTimezone(self::TIMEZONE)
            ->locale('id')
            ->isoFormat('HH:mm - DD MMMM YYYY');
    }

    private static function parse(string|CarbonInterface $tanggal): Carbon
    {
        if ($tanggal instanceof CarbonInterface) {
            return Carbon::instance($tanggal)->setTimezone(self::TIMEZONE);
        }

        return Carbon::parse($tanggal, self::TIMEZONE);
    }

    /**
     * Path SVG area chart yang setara Recharts <Area type="monotone"> di dashboard.
     * Mengembalikan [pathArea, pathLine, titikPertama, titikTerakhir] dalam viewBox 0 0 100 80.
     *
     * @param  array<int, array{tanggal: string, saldo: float|int}>  $trend
     * @return array{area: string, line: string, first: array{0: float, 1: float}, last: array{0: float, 1: float}}
     */
    public static function areaChartPaths(array $trend, float $width = 100, float $height = 80, float $pad = 5): array
    {
        $values = array_map(fn ($p) => (float) $p['saldo'], $trend);
        $count = max(count($values), 1);
        $min = min($values ?: [0]);
        $max = max($values ?: [0]);
        if ($max === $min) {
            $max = $min + 1;
        }

        $points = [];
        foreach ($values as $i => $v) {
            $x = $count === 1 ? $width / 2 : $pad + ($i / ($count - 1)) * ($width - 2 * $pad);
            $y = $pad + (1 - (($v - $min) / ($max - $min))) * ($height - 2 * $pad);
            $points[] = [$x, $y];
        }

        // Kurva halus Catmull-Rom -> cubic Bezier (mendekati monotone Recharts).
        $line = '';
        foreach ($points as $i => [$x, $y]) {
            if ($i === 0) {
                $line .= sprintf('M %.2f %.2f', $x, $y);
                continue;
            }
            [$px, $py] = $points[$i - 1];
            [$ppx, $ppy] = $points[max($i - 2, 0)];
            [$nx, $ny] = $points[min($i + 1, $count - 1)];
            $c1x = $px + ($x - $ppx) / 6;
            $c1y = $py + ($y - $ppy) / 6;
            $c2x = $x - ($nx - $px) / 6;
            $c2y = $y - ($ny - $py) / 6;
            $line .= sprintf(' C %.2f %.2f, %.2f %.2f, %.2f %.2f', $c1x, $c1y, $c2x, $c2y, $x, $y);
        }

        $first = $points[0] ?? [0, $height];
        $last = $points[$count - 1] ?? [$width, $height];
        $area = $line.sprintf(' L %.2f %.2f L %.2f %.2f Z', $last[0], $height, $first[0], $height);

        return ['area' => $area, 'line' => $line, 'first' => $first, 'last' => $last];
    }
}
