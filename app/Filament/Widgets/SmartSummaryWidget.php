<?php

namespace App\Filament\Widgets;

use App\Services\SmartPortalClient;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SmartSummaryWidget extends BaseWidget
{
    protected static ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $summary = app(SmartPortalClient::class)->summary();

        if (! ($summary['configured'] ?? false)) {
            return [
                Stat::make('Integrasi SMART', 'Belum Aktif')
                    ->description('Isi SMART_API_URL & SMART_API_TOKEN di .env')
                    ->color('warning'),
            ];
        }

        if ($summary['offline'] ?? false) {
            return [
                Stat::make('Integrasi SMART', 'Offline / Timeout')
                    ->description('Gagal memuat ringkasan dari smart.darulmaarif.biz.id')
                    ->color('danger'),
            ];
        }

        return [
            Stat::make('Total Siswa (SMART)', number_format((int) ($summary['students_total'] ?? 0)))
                ->description('Data tersinkron via API')
                ->color('success'),
            Stat::make('Pendaftar PPDB (SMART)', number_format((int) ($summary['applicants_total'] ?? 0)))
                ->description('Semua jenjang')
                ->color('info'),
        ];
    }
}
