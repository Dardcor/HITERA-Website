<?php

namespace Tests\Unit;

use App\Support\HiteraFormat;
use PHPUnit\Framework\TestCase;

class HiteraFormatTest extends TestCase
{
    public function test_format_rupiah(): void
    {
        $this->assertSame('Rp 1.500.000', HiteraFormat::rupiah(1500000));
        $this->assertSame('Rp 0', HiteraFormat::rupiah(0));
        $this->assertSame('-Rp 5.000', HiteraFormat::rupiah(-5000));
    }

    public function test_tambah_hari(): void
    {
        $this->assertSame('2026-12-16', HiteraFormat::tambahHari('2026-12-15', 1));
        $this->assertSame('2026-12-14', HiteraFormat::tambahHari('2026-12-15', -1));
    }

    public function test_area_chart_paths(): void
    {
        $trend = [
            ['tanggal' => '2026-12-09', 'saldo' => 100],
            ['tanggal' => '2026-12-10', 'saldo' => 300],
            ['tanggal' => '2026-12-11', 'saldo' => 200],
        ];
        $chart = HiteraFormat::areaChartPaths($trend);

        $this->assertStringStartsWith('M ', $chart['line']);
        $this->assertStringEndsWith('Z', $chart['area']);
        $this->assertCount(2, $chart['first']);
        $this->assertCount(2, $chart['last']);
    }
}
