<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Cases;
use App\Models\Challan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = null;
        $endDate = null;

        if ($request->filled('date_range')) {
            $dateRange = $request->get('date_range');
            if (str_contains($dateRange, ' to ')) {
                $parts = explode(' to ', $dateRange);
                try {
                    $startDate = Carbon::parse(trim($parts[0]))->startOfDay();
                    $endDate = Carbon::parse(trim($parts[1]))->endOfDay();
                } catch (\Exception $e) {
                    $startDate = null;
                    $endDate = null;
                }
            } else {
                try {
                    $startDate = Carbon::parse(trim($dateRange))->startOfDay();
                    $endDate = Carbon::parse(trim($dateRange))->endOfDay();
                } catch (\Exception $e) {
                    $startDate = null;
                    $endDate = null;
                }
            }
        }

        // Default to current date (today)
        if (!$startDate || !$endDate) {
            $startDate = Carbon::today()->startOfDay();
            $endDate = Carbon::today()->endOfDay();
        }

        $totalCases = Cases::whereBetween('violation_datetime', [$startDate, $endDate])->count();
        $totalChallans = Challan::whereBetween('date', [$startDate, $endDate])->count();
        $totalRevenue = Challan::whereBetween('date', [$startDate, $endDate])->sum('fine_amount') ?? 0;

        $months = [];
        $casesTrend = [];
        $revenueTrend = [];

        $diffInDays = $startDate->diffInDays($endDate);

        if ($diffInDays <= 31) {
            // Daily granularity
            $current = $startDate->copy();
            while ($current->lte($endDate)) {
                $months[] = $current->format('d M');
                
                $casesCount = Cases::whereDate('violation_datetime', $current)->count();
                $revenue = Challan::whereDate('date', $current)->sum('fine_amount') ?? 0;

                $casesTrend[] = $casesCount;
                $revenueTrend[] = (float)$revenue;

                $current->addDay();
            }
        } else {
            // Monthly granularity
            $current = $startDate->copy()->startOfMonth();
            $endMonth = $endDate->copy()->startOfMonth();
            while ($current->lte($endMonth)) {
                $months[] = $current->format('M Y');

                $casesCount = Cases::whereYear('violation_datetime', $current->year)
                                   ->whereMonth('violation_datetime', $current->month)
                                   ->count();
                
                $revenue = Challan::whereYear('date', $current->year)
                                  ->whereMonth('date', $current->month)
                                  ->sum('fine_amount') ?? 0;

                $casesTrend[] = $casesCount;
                $revenueTrend[] = (float)$revenue;

                $current->addMonth();
            }
        }

        $defaultDateRange = $startDate->format('Y-m-d');
        $dateRangeValue = $request->get('date_range', $defaultDateRange);

        return view('admin.reports', compact('totalCases', 'totalChallans', 'totalRevenue', 'months', 'casesTrend', 'revenueTrend', 'dateRangeValue'));
    }
}
