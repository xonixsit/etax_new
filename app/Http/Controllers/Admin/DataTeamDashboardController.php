<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class DataTeamDashboardController extends Controller
{
    public function index(Request $request)
    {
        // Show only successful payments
        $total_invoices = Invoice::where('payment_status', 1)->count();
        $total_revenue = Invoice::where('payment_status', 1)->sum('total_amount');
        $avg_revenue = Invoice::where('payment_status', 1)->avg('total_amount');

        return view('admin.data_team.dashboard', compact('total_invoices', 'total_revenue', 'avg_revenue'));
    }
}
