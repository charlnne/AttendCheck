<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Carbon\Carbon;

class DashboardApiController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $attendanceToday = Attendance::whereDate('created_at', $today)
            ->selectRaw("
                SUM(CASE WHEN statusAbsen = 'Masuk' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN statusAbsen = 'Izin' THEN 1 ELSE 0 END) as permission_count,
                SUM(CASE WHEN statusAbsen = 'Absen' THEN 1 ELSE 0 END) as absent_count
            ")
            ->first();

        $previousMonth = Carbon::now()->subMonth();
        $attendanceLastMonth = Attendance::whereMonth('created_at', $previousMonth->month)
            ->selectRaw("
                SUM(CASE WHEN statusAbsen = 'Masuk' THEN 1 ELSE 0 END) as present_count,
                SUM(CASE WHEN statusAbsen = 'Izin' THEN 1 ELSE 0 END) as permission_count,
                SUM(CASE WHEN statusAbsen = 'Absen' THEN 1 ELSE 0 END) as absent_count
            ")
            ->first();

        $monthlyAttendance = Attendance::whereMonth('created_at', $today->month)->count();

        return response()->json([
            'attendanceToday' => [
                'present_count' => (int) ($attendanceToday->present_count ?? 0),
                'permission_count' => (int) ($attendanceToday->permission_count ?? 0),
                'absent_count' => (int) ($attendanceToday->absent_count ?? 0),
            ],
            'percentagePresentIncrease' => $this->calculatePercentageChange(
                $attendanceLastMonth->present_count ?? 0,
                $attendanceToday->present_count ?? 0
            ),
            'percentagePermissionIncrease' => $this->calculatePercentageChange(
                $attendanceLastMonth->permission_count ?? 0,
                $attendanceToday->permission_count ?? 0
            ),
            'percentageAbsentIncrease' => $this->calculatePercentageChange(
                $attendanceLastMonth->absent_count ?? 0,
                $attendanceToday->absent_count ?? 0
            ),
            'monthlyAttendance' => $monthlyAttendance,
        ]);
    }

    private function calculatePercentageChange($previous, $current)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return (($current - $previous) / $previous) * 100;
    }
}
