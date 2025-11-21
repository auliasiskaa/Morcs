<?php

namespace App\Http\Controllers;

use App\Models\Masalah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari request
        $filterType = $request->get('filter_type', 'day');
        $filterValue = $request->get('filter_value');

        $status = $request->get('status');
        $view   = $request->get('view'); // apakah view = customers (rekap per user)

        // Query dasar
        $query = Masalah::query();

        // Filter tanggal / bulan / tahun
        if ($filterType === 'day' && $filterValue) {
            $query->whereDate('updated_at', Carbon::parse($filterValue));
        } elseif ($filterType === 'month' && $filterValue) {
            $query->whereYear('updated_at', Carbon::parse($filterValue)->year)
                  ->whereMonth('updated_at', Carbon::parse($filterValue)->month);
        } elseif ($filterType === 'year' && $filterValue) {
            $query->whereYear('updated_at', $filterValue);
        } else {
            // Default: hari ini
            $query->whereDate('updated_at', Carbon::today());
        }

        // Jika ada filter status
        if ($status) {
            $query->where('status', $status);
        }

        // Ambil data masalah untuk tabel
        $masalah = $query->with('user')->orderBy('updated_at', 'desc')->get();

        // Statistik
        $totalMasalah     = (clone $query)->count();
        $countBelumSelesai = (clone $query)->where('status', 'Belum selesai')->count();
        $countDiproses     = (clone $query)->where('status', 'Diproses')->count();
        $countRevisi       = (clone $query)->where('status', 'revisi')->count();
        $countSelesai      = (clone $query)->where('status', 'Selesai')->count();

        // Total user
        $totalUsers = User::count();

        // Notifikasi admin (bisa disesuaikan sesuai model notifikasi kamu)
        $notifications = Auth::user()->notifications()
            ->whereNull('read_at')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Rekap per pelanggan (jika view = customers)
        $byCustomers = collect();
        if ($view === 'customers') {
            $byCustomers = Masalah::selectRaw('user_id,
                    COUNT(*) as total,
                    SUM(CASE WHEN status = "Belum selesai" THEN 1 ELSE 0 END) as belum_selesai,
                    SUM(CASE WHEN status = "Diproses" THEN 1 ELSE 0 END) as diproses,
                    SUM(CASE WHEN status = "revisi" THEN 1 ELSE 0 END) as revisi,
                    SUM(CASE WHEN status = "Selesai" THEN 1 ELSE 0 END) as selesai
                ')
                ->groupBy('user_id')
                ->with('user')
                ->get();
        }

        return view('dashboardadmin.dashboardadmin', compact(
            'filterType',
            'filterValue',
            'status',
            'view',
            'masalah',
            'totalMasalah',
            'countBelumSelesai',
            'countDiproses',
            'countRevisi',
            'countSelesai',
            'totalUsers',
            'notifications',
            'byCustomers'
        ));
    }
}
