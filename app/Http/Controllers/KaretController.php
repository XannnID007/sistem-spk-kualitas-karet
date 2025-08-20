<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KualitasKaret;
use Illuminate\Support\Facades\Auth;

class KaretController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $query = KualitasKaret::with('user');

        // If operator, only show their own data
        if ($user->isOperator()) {
            $query->where('user_id', $user->user_id);
        }

        $dataKaret = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('karet.index', compact('dataKaret'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('karet.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_batch' => 'required|string|max:50',
            'elastisitas' => 'required|numeric|min:0|max:100',
            'ketebalan' => 'required|numeric|min:0',
            'kekuatan_tarik' => 'required|numeric|min:0',
            'ketahanan_suhu' => 'required|numeric|min:0',
            'kadar_air' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:1000',
        ], [
            'kode_batch.required' => 'Kode batch wajib diisi',
            'elastisitas.required' => 'Elastisitas wajib diisi',
            'elastisitas.numeric' => 'Elastisitas harus berupa angka',
            'elastisitas.min' => 'Elastisitas minimal 0',
            'elastisitas.max' => 'Elastisitas maksimal 100',
            'ketebalan.required' => 'Ketebalan wajib diisi',
            'ketebalan.numeric' => 'Ketebalan harus berupa angka',
            'kekuatan_tarik.required' => 'Kekuatan tarik wajib diisi',
            'kekuatan_tarik.numeric' => 'Kekuatan tarik harus berupa angka',
            'ketahanan_suhu.required' => 'Ketahanan suhu wajib diisi',
            'ketahanan_suhu.numeric' => 'Ketahanan suhu harus berupa angka',
            'kadar_air.required' => 'Kadar air wajib diisi',
            'kadar_air.numeric' => 'Kadar air harus berupa angka',
            'kadar_air.max' => 'Kadar air maksimal 100%',
        ]);

        // Get classification result from Decision Tree
        $klasifikasi = KualitasKaret::klasifikasiKualitas($request->all());

        $dataKaret = KualitasKaret::create([
            'kode_batch' => $request->kode_batch,
            'elastisitas' => $request->elastisitas,
            'ketebalan' => $request->ketebalan,
            'kekuatan_tarik' => $request->kekuatan_tarik,
            'ketahanan_suhu' => $request->ketahanan_suhu,
            'kadar_air' => $request->kadar_air,
            'hasil_kualitas' => $klasifikasi['hasil_kualitas'],
            'akurasi_prediksi' => $klasifikasi['akurasi_prediksi'],
            'user_id' => Auth::id(),
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('karet.show', $dataKaret->karet_id)
            ->with('success', 'Data kualitas karet berhasil disimpan!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $user = Auth::user();
        $dataKaret = KualitasKaret::with('user')->findOrFail($id);

        // Check access rights
        if ($user->isOperator() && $dataKaret->user_id !== $user->user_id) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }

        return view('karet.show', compact('dataKaret'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = Auth::user();
        $dataKaret = KualitasKaret::findOrFail($id);

        // Check access rights
        if ($user->isOperator() && $dataKaret->user_id !== $user->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
        }

        return view('karet.edit', compact('dataKaret'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $dataKaret = KualitasKaret::findOrFail($id);

        // Check access rights
        if ($user->isOperator() && $dataKaret->user_id !== $user->user_id) {
            abort(403, 'Anda tidak memiliki akses untuk mengedit data ini.');
        }

        $request->validate([
            'kode_batch' => 'required|string|max:50',
            'elastisitas' => 'required|numeric|min:0|max:100',
            'ketebalan' => 'required|numeric|min:0',
            'kekuatan_tarik' => 'required|numeric|min:0',
            'ketahanan_suhu' => 'required|numeric|min:0',
            'kadar_air' => 'required|numeric|min:0|max:100',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // Recalculate classification
        $klasifikasi = KualitasKaret::klasifikasiKualitas($request->all());

        // For admin, allow manual override of classification
        if ($user->isAdmin() && $request->has('hasil_kualitas_manual')) {
            $klasifikasi['hasil_kualitas'] = $request->hasil_kualitas_manual;
        }

        $dataKaret->update([
            'kode_batch' => $request->kode_batch,
            'elastisitas' => $request->elastisitas,
            'ketebalan' => $request->ketebalan,
            'kekuatan_tarik' => $request->kekuatan_tarik,
            'ketahanan_suhu' => $request->ketahanan_suhu,
            'kadar_air' => $request->kadar_air,
            'hasil_kualitas' => $klasifikasi['hasil_kualitas'],
            'akurasi_prediksi' => $klasifikasi['akurasi_prediksi'],
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('karet.show', $dataKaret->karet_id)
            ->with('success', 'Data kualitas karet berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $user = Auth::user();

        // Only admin can delete
        if (!$user->isAdmin()) {
            abort(403, 'Anda tidak memiliki akses untuk menghapus data.');
        }

        $dataKaret = KualitasKaret::findOrFail($id);
        $dataKaret->delete();

        return redirect()->route('karet.index')
            ->with('success', 'Data kualitas karet berhasil dihapus!');
    }
}
