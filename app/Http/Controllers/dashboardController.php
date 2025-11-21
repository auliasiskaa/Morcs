<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\masalah;
use Carbon\Carbon;

class dashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        $filterType = $request->get('filter_type', 'day'); // default day
        $filterValue = $request->get('filter_value'); // misal: 2025-09-08, 2025-09, 2025

        $query = $user->masalah();

        // Filter sesuai pilihan user
        if ($filterType == 'day' && $filterValue) {
            $query->whereDate('updated_at', Carbon::parse($filterValue));
        } elseif ($filterType == 'month' && $filterValue) {
            $query->whereMonth('updated_at', Carbon::parse($filterValue)->month)
                ->whereYear('updated_at', Carbon::parse($filterValue)->year);
        } elseif ($filterType == 'year' && $filterValue) {
            $query->whereYear('updated_at', $filterValue);
        } else {
            // default hari ini
            $query->whereDate('updated_at', Carbon::today());
        }

        $masalah = $query->orderBy('updated_at', 'desc')->get();

        $notifications = auth()->user()->notifications()
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->take(5)->get();

        return view('dashboard.dashboard', compact('masalah', 'notifications', 'filterType', 'filterValue'));
    }

}
