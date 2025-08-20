<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KualitasKaret;
use App\Models\User;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        // Base query
        $query = KualitasKaret::with('user');

        // If operator, only show their own data
        if ($user->isOperator()) {
            $query->where('user_id', $user->user_id);
        }

        // Date filter
        $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->format('Y-m-d'));

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [
                Carbon::parse($tanggalMulai)->startOfDay(),
                Carbon::parse($tanggalSelesai)->endOfDay()
            ]);
        }

        // Quality filter
        if ($request->filled('kualitas')) {
            $query->where('hasil_kualitas', $request->kualitas);
        }

        // User filter (admin only)
        if ($user->isAdmin() && $request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $dataLaporan = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $statistik = [
            'total' => $query->count(),
            'baik' => (clone $query)->where('hasil_kualitas', 'Baik')->count(),
            'sedang' => (clone $query)->where('hasil_kualitas', 'Sedang')->count(),
            'buruk' => (clone $query)->where('hasil_kualitas', 'Buruk')->count(),
        ];

        // Average accuracy
        $rataRataAkurasi = $query->avg('akurasi_prediksi');

        // Users for filter (admin only)
        $users = [];
        if ($user->isAdmin()) {
            $users = User::where('aktif', true)->orderBy('nama')->get();
        }

        return view('laporan.index', compact(
            'dataLaporan',
            'statistik',
            'rataRataAkurasi',
            'users',
            'tanggalMulai',
            'tanggalSelesai'
        ));
    }

    /**
     * Export laporan to PDF
     */
    public function exportPdf(Request $request)
    {
        $user = auth()->user();
        $query = KualitasKaret::with('user');

        if ($user->isOperator()) {
            $query->where('user_id', $user->user_id);
        }

        // Apply same filters as index
        $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->format('Y-m-d'));

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [
                Carbon::parse($tanggalMulai)->startOfDay(),
                Carbon::parse($tanggalSelesai)->endOfDay()
            ]);
        }

        if ($request->filled('kualitas')) {
            $query->where('hasil_kualitas', $request->kualitas);
        }

        if ($user->isAdmin() && $request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $dataLaporan = $query->orderBy('created_at', 'desc')->get();

        $statistik = [
            'total' => $dataLaporan->count(),
            'baik' => $dataLaporan->where('hasil_kualitas', 'Baik')->count(),
            'sedang' => $dataLaporan->where('hasil_kualitas', 'Sedang')->count(),
            'buruk' => $dataLaporan->where('hasil_kualitas', 'Buruk')->count(),
        ];

        // Generate PDF view
        $html = view('laporan.pdf', compact(
            'dataLaporan',
            'statistik',
            'tanggalMulai',
            'tanggalSelesai'
        ))->render();

        // For now, return HTML (you can integrate with DomPDF later)
        return response($html)
            ->header('Content-Type', 'text/html')
            ->header('Content-Disposition', 'attachment; filename="laporan-kualitas-karet-' . date('Y-m-d') . '.html"');
    }

    /**
     * Export laporan to Excel
     */
    public function exportExcel(Request $request)
    {
        $user = auth()->user();
        $query = KualitasKaret::with('user');

        if ($user->isOperator()) {
            $query->where('user_id', $user->user_id);
        }

        // Apply same filters as index
        $tanggalMulai = $request->get('tanggal_mulai', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $tanggalSelesai = $request->get('tanggal_selesai', Carbon::now()->format('Y-m-d'));

        if ($tanggalMulai && $tanggalSelesai) {
            $query->whereBetween('created_at', [
                Carbon::parse($tanggalMulai)->startOfDay(),
                Carbon::parse($tanggalSelesai)->endOfDay()
            ]);
        }

        if ($request->filled('kualitas')) {
            $query->where('hasil_kualitas', $request->kualitas);
        }

        if ($user->isAdmin() && $request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $dataLaporan = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV content
        $csvContent = "Kode Batch,Elastisitas (%),Ketebalan (mm),Kekuatan Tarik (MPa),Ketahanan Suhu (°C),Kadar Air (%),Hasil Kualitas,Akurasi (%),Operator,Tanggal Input,Catatan\n";

        foreach ($dataLaporan as $item) {
            $csvContent .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,\"%s\"\n",
                $item->kode_batch,
                $item->elastisitas,
                $item->ketebalan,
                $item->kekuatan_tarik,
                $item->ketahanan_suhu,
                $item->kadar_air,
                $item->hasil_kualitas,
                $item->akurasi_prediksi,
                $item->user->nama,
                $item->created_at->format('d/m/Y H:i'),
                str_replace('"', '""', $item->catatan ?? '')
            );
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="laporan-kualitas-karet-' . date('Y-m-d') . '.csv"');
    }
}
