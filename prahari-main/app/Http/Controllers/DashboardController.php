<?php

namespace App\Http\Controllers;

use App\Models\Prahari;
use App\Models\Cases;
use App\Models\Challan;
use App\Models\Payment;
use App\Models\Withdrawal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function dashboard(Request $request)
    {
        $today = Carbon::today();
        $filter = $request->get('filter', '6_months');
        
        $data['total_praharis'] = Prahari::count();
        $data['active_praharis'] = Prahari::where('status', 'Active')->count();
        
        $data['total_cases'] = Cases::count();
        $data['today_cases'] = Cases::whereDate('violation_datetime', $today)->count();
        
        $data['total_challans'] = Challan::count();
        $data['today_challans'] = Challan::whereDate('date', $today)->count();
        
        $data['total_revenue'] = Challan::get()->sum('fine_amount');
        
        $data['pending_withdrawals'] = Withdrawal::where('status', 'Pending')->sum('amount');
        
        // cases ChartLogic
        $months = [];
        $casesChartData = [];

        if ($filter == 'this_month' || $filter == 'last_month') {
            $date = ($filter == 'this_month') ? Carbon::now() : Carbon::now()->subMonth();
            $daysInMonth = $date->daysInMonth;
            
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $currentDay = $date->copy()->day($i);
                $months[] = $i;
                $casesChartData[] = Cases::whereDate('violation_datetime', $currentDay)->count();
            }
        } else {
            // Default 6 Months 
            for ($i = 5; $i >= 0; $i--) {
                $m = Carbon::now()->subMonths($i);
                $months[] = $m->format('M');
                $casesChartData[] = Cases::whereYear('violation_datetime', $m->year)
                                         ->whereMonth('violation_datetime', $m->month)
                                         ->count();
            }
        }
        
        $data['cases_labels'] = $months;
        $data['cases_data'] = $casesChartData;
        $data['filter'] = $filter;
        
        // Challan Pie Chart
        $data['challan_paid'] = Challan::where('status', 'Paid')->count();
        $data['challan_pending'] = Challan::where('status', 'Pending')->count();
        $data['challan_cancelled'] = Challan::where('status', 'Cancelled')->count();

        return view('admin.dashboard', $data);
    }
}
