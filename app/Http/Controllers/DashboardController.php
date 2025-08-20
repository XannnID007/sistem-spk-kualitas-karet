<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KualitasKaret;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Base query
        $query = KualitasKaret::query();

        // If operator, only show their own data
        if ($user->isOperator()) {
            $query->where('user_id', $user->user_id);
        }

        // Statistics
        $totalData = $query->count();
        $dataHariIni = $query->whereDate('created_at', today())->count();
        $dataBulanIni = $query->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Quality distribution
        $kualitasBaik = $query->where('hasil_kualitas', 'Baik')->count();
        $kualitasSedang = $query->where('hasil_kualitas', 'Sedang')->count();
        $kualitasBuruk = $query->where('hasil_kualitas', 'Buruk')->count();

        // Recent data
        $dataRecent = $query->with('user')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Chart data for last 7 days
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = $query->whereDate('created_at', $date)->count();
            $chartData[] = [
                'date' => $date->format('d/m'),
                'count' => $count
            ];
        }

        // Additional stats for admin
        $totalPengguna = 0;
        if ($user->isAdmin()) {
            $totalPengguna = User::where('aktif', true)->count();
        }

        return view('dashboard.index', compact(
            'totalData',
            'dataHariIni',
            'dataBulanIni',
            'kualitasBaik',
            'kualitasSedang',
            'kualitasBuruk',
            'dataRecent',
            'chartData',
            'totalPengguna'
        ));
    }
}
