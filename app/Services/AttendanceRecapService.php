<?php

namespace App\Services;

use App\Models\Lokasi;
use App\Models\PengajuanIzin;
use App\Models\Presensi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AttendanceRecapService
{
    public const LATE_THRESHOLD_MINUTES = 200;

    /**
     * Build monthly attendance and lateness recap strictly scoped to one branch.
     *
     * @param  Collection<int, User>|null  $preloadedEmployees
     * @return array{
     *   lokasi: Lokasi,
     *   month: string,
     *   month_label: string,
     *   threshold_minutes: int,
     *   summary: array{total_employees: int, hijau: int, kuning: int, merah: int},
     *   rows: array<int, array{
     *     user_id: int,
     *     nik: string,
     *     name: string,
     *     division: string,
     *     branch_name: string,
     *     present_days: int,
     *     on_time_days: int,
     *     late_days: int,
     *     leave_days: int,
     *     total_late_minutes: int,
     *     approved_late_excuses: int,
     *     indicator: string,
     *     indicator_label: string,
     *     indicator_note: string
     *   }>
     * }
     */
    public function monthlyBranchRecap(Lokasi $lokasi, ?string $month = null, ?Collection $preloadedEmployees = null): array
    {
        $tz = config('attendance.timezone', 'Asia/Makassar');
        $parsedMonth = is_string($month) && preg_match('/^\d{4}-\d{2}$/', $month) === 1
            ? Carbon::createFromFormat('Y-m', $month, $tz)->startOfMonth()
            : now($tz)->startOfMonth();

        $start = $parsedMonth->copy()->startOfMonth();
        $end = $parsedMonth->copy()->endOfMonth();

        $employees = $preloadedEmployees ?? User::query()
            ->whereIn('role', ['karyawan', 'supervisor', 'manajement'])
            ->where('is_active', true)
            ->where('lokasi_id', $lokasi->id)
            ->orderBy('name')
            ->get();

        $userIds = $employees->pluck('id')->all();

        $presensisByUser = Presensi::query()
            ->whereIn('user_id', $userIds)
            ->whereDate('attendance_date', '>=', $start->toDateString())
            ->whereDate('attendance_date', '<=', $end->toDateString())
            ->get()
            ->groupBy('user_id');

        $approvedLateExcusesByUser = PengajuanIzin::query()
            ->whereIn('user_id', $userIds)
            ->where('jenis', 'Izin Terlambat')
            ->where('status_izin', PengajuanIzin::STATUS_APPROVED)
            ->whereDate('tgl_mulai', '<=', $end->toDateString())
            ->whereDate('tgl_selesai', '>=', $start->toDateString())
            ->get()
            ->groupBy('user_id');

        $counts = ['hijau' => 0, 'kuning' => 0, 'merah' => 0];
        $rows = [];

        foreach ($employees as $employee) {
            $logs = $presensisByUser->get($employee->id, collect());
            $approvedExcuses = $approvedLateExcusesByUser->get($employee->id, collect())->count();

            $onTimeDays = $logs->where('status', Presensi::STATUS_ON_TIME)->count();
            $lateDays = $logs->where('status', Presensi::STATUS_LATE)->count();
            $leaveDays = $logs->filter(fn (Presensi $item) => $item->isLeaveStatus())->count();
            $totalLateMinutes = (int) $logs->sum('late_minutes');

            if ($totalLateMinutes >= self::LATE_THRESHOLD_MINUTES) {
                $indicator = 'merah';
                $indicatorLabel = 'Warning (>= '.self::LATE_THRESHOLD_MINUTES.' mnt)';
                $indicatorNote = 'Total telat mencapai batas '.self::LATE_THRESHOLD_MINUTES.' menit/bulan';
            } elseif ($totalLateMinutes > 0 && $approvedExcuses > 0) {
                $indicator = 'kuning';
                $indicatorLabel = 'Terlambat Berizin';
                $indicatorNote = $approvedExcuses.' izin terlambat disetujui';
            } else {
                $indicator = 'hijau';
                $indicatorLabel = 'Aman (< '.self::LATE_THRESHOLD_MINUTES.' mnt)';
                $indicatorNote = $totalLateMinutes > 0
                    ? 'Di bawah batas '.self::LATE_THRESHOLD_MINUTES.' menit'
                    : 'Tidak ada keterlambatan';
            }

            $counts[$indicator]++;

            $rows[] = [
                'user_id' => $employee->id,
                'nik' => (string) $employee->nik,
                'name' => $employee->name,
                'division' => (string) ($employee->division ?? '-'),
                'branch_name' => $lokasi->nama_lokasi,
                'present_days' => $onTimeDays + $lateDays,
                'on_time_days' => $onTimeDays,
                'late_days' => $lateDays,
                'leave_days' => $leaveDays,
                'total_late_minutes' => $totalLateMinutes,
                'approved_late_excuses' => $approvedExcuses,
                'indicator' => $indicator,
                'indicator_label' => $indicatorLabel,
                'indicator_note' => $indicatorNote,
            ];
        }

        return [
            'lokasi' => $lokasi,
            'month' => $start->format('Y-m'),
            'month_label' => $start->copy()->locale('id')->translatedFormat('F Y'),
            'threshold_minutes' => self::LATE_THRESHOLD_MINUTES,
            'summary' => [
                'total_employees' => count($rows),
                'hijau' => $counts['hijau'],
                'kuning' => $counts['kuning'],
                'merah' => $counts['merah'],
            ],
            'rows' => $rows,
        ];
    }

    /**
     * Build Excel SpreadsheetML 2003 XML for a single branch monthly recap.
     *
     * @param  array<string, mixed>  $recap
     */
    public function buildBranchExcelXml(array $recap): string
    {
        /** @var Lokasi $lokasi */
        $lokasi = $recap['lokasi'];
        $summary = $recap['summary'];
        $rows = $recap['rows'];

        $code = $lokasi->kode_cabang ?: 'CBG';
        $sheetName = preg_replace('/[\\\\\/\?\*\[\]:]/', '', 'Rekap '.$code) ?: 'Rekap Cabang';
        $sheetName = mb_substr($sheetName, 0, 31);

        $esc = static fn (mixed $value): string => htmlspecialchars((string) $value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $xml = [];
        $xml[] = '<?xml version="1.0" encoding="UTF-8"?>';
        $xml[] = '<?mso-application progid="Excel.Sheet"?>';
        $xml[] = '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"'
            .' xmlns:o="urn:schemas-microsoft-com:office:office"'
            .' xmlns:x="urn:schemas-microsoft-com:office:excel"'
            .' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">';
        $xml[] = '<Styles>';
        $xml[] = '<Style ss:ID="Default" ss:Name="Normal"><Alignment ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="11" ss:Color="#0F2E2B"/></Style>';
        $xml[] = '<Style ss:ID="Title"><Font ss:FontName="Calibri" ss:Size="14" ss:Bold="1" ss:Color="#0F766E"/></Style>';
        $xml[] = '<Style ss:ID="MetaLabel"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#3D5754"/></Style>';
        $xml[] = '<Style ss:ID="MetaValue"><Font ss:FontName="Calibri" ss:Size="10" ss:Color="#0F2E2B"/></Style>';
        $xml[] = '<Style ss:ID="Header"><Alignment ss:Horizontal="Center" ss:Vertical="Center" ss:WrapText="1"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/><Interior ss:Color="#0F766E" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0B2E2B"/></Borders></Style>';
        $xml[] = '<Style ss:ID="CellText"><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D2DFDB"/></Borders></Style>';
        $xml[] = '<Style ss:ID="CellNum"><Alignment ss:Horizontal="Right" ss:Vertical="Center"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D2DFDB"/></Borders></Style>';
        $xml[] = '<Style ss:ID="StatusHijau"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#0F5132"/><Interior ss:Color="#D8EFE5" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#9CD3BA"/></Borders></Style>';
        $xml[] = '<Style ss:ID="StatusKuning"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#784B00"/><Interior ss:Color="#F6ECCB" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DFC46F"/></Borders></Style>';
        $xml[] = '<Style ss:ID="StatusMerah"><Alignment ss:Horizontal="Center" ss:Vertical="Center"/><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#8A1C24"/><Interior ss:Color="#F7D8D8" ss:Pattern="Solid"/><Borders><Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#DF9EA3"/></Borders></Style>';
        $xml[] = '<Style ss:ID="TotalRow"><Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#0F2E2B"/><Interior ss:Color="#EAF0EE" ss:Pattern="Solid"/><Borders><Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#0F766E"/></Borders></Style>';
        $xml[] = '</Styles>';

        $xml[] = '<Worksheet ss:Name="'.$esc($sheetName).'">';
        $xml[] = '<Table>';
        $widths = [36, 95, 145, 115, 75, 75, 75, 75, 110, 95, 130, 195];
        foreach ($widths as $width) {
            $xml[] = '<Column ss:AutoFitWidth="0" ss:Width="'.$width.'"/>';
        }

        $xml[] = '<Row ss:Height="24"><Cell ss:StyleID="Title"><Data ss:Type="String">LAPORAN REKAP KEHADIRAN &amp; KETERLAMBATAN PER CABANG</Data></Cell></Row>';
        $xml[] = '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">Cabang</Data></Cell><Cell ss:StyleID="MetaValue"><Data ss:Type="String">'.$esc($lokasi->nama_lokasi.' ('.$code.')').'</Data></Cell></Row>';
        $xml[] = '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">Periode</Data></Cell><Cell ss:StyleID="MetaValue"><Data ss:Type="String">'.$esc($recap['month_label']).'</Data></Cell></Row>';
        $xml[] = '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">Batas Keterlambatan</Data></Cell><Cell ss:StyleID="MetaValue"><Data ss:Type="String">'.$esc($recap['threshold_minutes'].' Menit / Bulan').'</Data></Cell></Row>';
        $xml[] = '<Row><Cell ss:StyleID="MetaLabel"><Data ss:Type="String">Diunduh</Data></Cell><Cell ss:StyleID="MetaValue"><Data ss:Type="String">'.$esc(now(config('attendance.timezone'))->format('d-m-Y H:i').' WITA').'</Data></Cell></Row>';
        $xml[] = '<Row/>';

        $headers = [
            'No',
            'NIK',
            'Nama Karyawan',
            'Divisi',
            'Hari Hadir',
            'Tepat Waktu',
            'Hari Telat',
            'Cuti/Sakit/Izin',
            'Total Telat (Menit)',
            'Izin Telat ACC',
            'Indikator Status',
            'Keterangan Otomatis',
        ];

        $xml[] = '<Row ss:Height="26">';
        foreach ($headers as $header) {
            $xml[] = '<Cell ss:StyleID="Header"><Data ss:Type="String">'.$esc($header).'</Data></Cell>';
        }
        $xml[] = '</Row>';

        $totalLateAll = 0;

        foreach ($rows as $idx => $row) {
            $totalLateAll += $row['total_late_minutes'];
            $statusStyle = match ($row['indicator']) {
                'merah' => 'StatusMerah',
                'kuning' => 'StatusKuning',
                default => 'StatusHijau',
            };

            $xml[] = '<Row ss:Height="20">';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.($idx + 1).'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$esc($row['nik']).'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$esc($row['name']).'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$esc($row['division']).'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['present_days'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['on_time_days'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['late_days'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['leave_days'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['total_late_minutes'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellNum"><Data ss:Type="Number">'.$row['approved_late_excuses'].'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="'.$statusStyle.'"><Data ss:Type="String">'.$esc($row['indicator_label']).'</Data></Cell>';
            $xml[] = '<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$esc($row['indicator_note']).'</Data></Cell>';
            $xml[] = '</Row>';
        }

        $xml[] = '<Row ss:Height="22">';
        $xml[] = '<Cell ss:StyleID="TotalRow"><Data ss:Type="String">Total</Data></Cell>';
        $xml[] = '<Cell ss:StyleID="TotalRow"><Data ss:Type="String">'.$esc($summary['total_employees'].' Karyawan').'</Data></Cell>';
        $xml[] = '<Cell ss:StyleID="TotalRow"><Data ss:Type="String">'.$esc('Hijau: '.$summary['hijau'].' | Kuning: '.$summary['kuning'].' | Merah: '.$summary['merah']).'</Data></Cell>';
        for ($i = 0; $i < 5; $i++) {
            $xml[] = '<Cell ss:StyleID="TotalRow"/>';
        }
        $xml[] = '<Cell ss:StyleID="TotalRow"><Data ss:Type="Number">'.$totalLateAll.'</Data></Cell>';
        for ($i = 0; $i < 3; $i++) {
            $xml[] = '<Cell ss:StyleID="TotalRow"/>';
        }
        $xml[] = '</Row>';

        $xml[] = '</Table>';
        $xml[] = '</Worksheet>';
        $xml[] = '</Workbook>';

        return implode("\n", $xml);
    }
}
