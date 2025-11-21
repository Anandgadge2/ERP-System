<?php

namespace App\Http\Controllers\Sales;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Sales\Sale;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function sales()
    {
        $today = Carbon::today();

        $totalSales = Sale::count();
        $totalRevenue = Sale::sum('total');

        $todaySales = Sale::whereDate('created_at', $today)->sum('total');
        $monthlySales = Sale::whereMonth('created_at', now()->month)->sum('total');

        $sales = Sale::latest()->get();

        return view('reports.sales', compact(
            'totalSales',
            'totalRevenue',
            'todaySales',
            'monthlySales',
            'sales'
        ));
    }
}
