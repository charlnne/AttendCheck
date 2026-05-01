<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Carbon\Carbon;


class DashboardController extends Controller
{
    public function index()
    {
        // Data untuk hari ini
        $today = Carbon::today();

        // Ambil data kehadiran hari ini
        $attendanceToday = Attendance::whereDate('created_at', $today)
            ->selectRaw("
                SUM(CASE WHEN statusAbsen = 'Masuk' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN statusAbsen = 'Izin' THEN 1 ELSE 0 END) as permission_count,
                SUM(CASE WHEN statusAbsen = 'Absen' THEN 1 ELSE 0 END) as absent_count
            ")
            ->first();

        // Ambil data bulan lalu
        $previousMonth = Carbon::now()->subMonth();

        // Ambil jumlah kehadiran bulan lalu
        $attendanceLastMonth = Attendance::whereMonth('created_at', $previousMonth->month)
            ->selectRaw("
                SUM(CASE WHEN statusAbsen = 'Masuk' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN statusAbsen = 'Izin' THEN 1 ELSE 0 END) as permission_count,
                SUM(CASE WHEN statusAbsen = 'Absen' THEN 1 ELSE 0 END) as absent_count
            ")
            ->first();

        // Menghitung presentase perubahan untuk hari ini
        $percentagePresentIncrease = $this->calculatePercentageChange($attendanceLastMonth->present_count, $attendanceToday->present_count);
        $percentagePermissionIncrease = $this->calculatePercentageChange($attendanceLastMonth->permission_count, $attendanceToday->permission_count);
        $percentageAbsentIncrease = $this->calculatePercentageChange($attendanceLastMonth->absent_count, $attendanceToday->absent_count);

        // Ambil total kehadiran bulan ini
        $monthlyAttendance = Attendance::whereMonth('created_at', $today->month)
            ->count();

        // Kirim data ke view
        return view('dashboard', [
            'attendanceToday' => $attendanceToday,
            'percentagePresentIncrease' => $percentagePresentIncrease,
            'percentagePermissionIncrease' => $percentagePermissionIncrease,
            'percentageAbsentIncrease' => $percentageAbsentIncrease,
            'monthlyAttendance' => $monthlyAttendance,
        ]);
    }

    // Fungsi untuk menghitung perubahan persentase
    private function calculatePercentageChange($previous, $current)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }

        return (($current - $previous) / $previous) * 100;
    }
}
