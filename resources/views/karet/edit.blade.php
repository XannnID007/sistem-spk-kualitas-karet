@extends('layouts.app')

@section('title', 'Edit Data Karet - Sistem Kualitas Karet')
@section('page-title', 'Edit Data Karet')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Edit Data Kualitas Karet</h3>
                <p class="mt-1 text-sm text-gray-600">Perbarui parameter kualitas karet - sistem akan mengklasifikasi ulang
                    secara otomatis</p>
            </div>

            <form method="POST" action="{{ route('karet.update', $dataKaret->karet_id) }}" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Current Classification Info -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Klasifikasi Saat Ini</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>Kualitas: <strong>{{ $dataKaret->hasil_kualitas }}</strong> dengan akurasi
                                    <strong>{{ number_format($dataKaret->akurasi_prediksi, 1) }}%</strong></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Kode Batch -->
                <div>
                    <label for="kode_batch" class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Batch <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_batch" id="kode_batch"
                        value="{{ old('kode_batch', $dataKaret->kode_batch) }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kode_batch') border-red-500 @enderror"
                        required>
                    @error('kode_batch')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Elastisitas -->
                    <div>
                        <label for="elastisitas" class="block text-sm font-medium text-gray-700 mb-1">
                            Elastisitas (%) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="elastisitas" id="elastisitas"
                            value="{{ old('elastisitas', $dataKaret->elastisitas) }}" step="0.01" min="0"
                            max="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('elastisitas') border-red-500 @enderror"
                            required>
                        @error('elastisitas')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Rentang: 0-100%</p>
                    </div>

                    <!-- Ketebalan -->
                    <div>
                        <label for="ketebalan" class="block text-sm font-medium text-gray-700 mb-1">
                            Ketebalan (mm) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="ketebalan" id="ketebalan"
                            value="{{ old('ketebalan', $dataKaret->ketebalan) }}" step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('ketebalan') border-red-500 @enderror"
                            required>
                        @error('ketebalan')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Dalam millimeter (mm)</p>
                    </div>

                    <!-- Kekuatan Tarik -->
                    <div>
                        <label for="kekuatan_tarik" class="block text-sm font-medium text-gray-700 mb-1">
                            Kekuatan Tarik (MPa) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="kekuatan_tarik" id="kekuatan_tarik"
                            value="{{ old('kekuatan_tarik', $dataKaret->kekuatan_tarik) }}" step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kekuatan_tarik') border-red-500 @enderror"
                            required>
                        @error('kekuatan_tarik')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Dalam MegaPascal (MPa)</p>
                    </div>

                    <!-- Ketahanan Suhu -->
                    <div>
                        <label for="ketahanan_suhu" class="block text-sm font-medium text-gray-700 mb-1">
                            Ketahanan Suhu (°C) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="ketahanan_suhu" id="ketahanan_suhu"
                            value="{{ old('ketahanan_suhu', $dataKaret->ketahanan_suhu) }}" step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('ketahanan_suhu') border-red-500 @enderror"
                            required>
                        @error('ketahanan_suhu')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Dalam derajat Celsius (°C)</p>
                    </div>

                    <!-- Kadar Air -->
                    <div class="md:col-span-2">
                        <label for="kadar_air" class="block text-sm font-medium text-gray-700 mb-1">
                            Kadar Air (%) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="kadar_air" id="kadar_air"
                            value="{{ old('kadar_air', $dataKaret->kadar_air) }}" step="0.01" min="0"
                            max="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kadar_air') border-red-500 @enderror"
                            required>
                        @error('kadar_air')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Rentang: 0-100% (semakin rendah semakin baik)</p>
                    </div>
                </div>

                @if (auth()->user()->isAdmin())
                    <!-- Manual Override (Admin Only) -->
                    <div class="border-t border-gray-200 pt-6">
                        <h4 class="text-md font-medium text-gray-900 mb-4">Override Manual (Admin Only)</h4>
                        <div>
                            <label for="hasil_kualitas_manual" class="block text-sm font-medium text-gray-700 mb-1">
                                Paksa Hasil Kualitas
                            </label>
                            <select name="hasil_kualitas_manual" id="hasil_kualitas_manual"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent">
                                <option value="">-- Gunakan Hasil Otomatis --</option>
                                <option value="Baik" {{ old('hasil_kualitas_manual') == 'Baik' ? 'selected' : '' }}>Baik
                                </option>
                                <option value="Sedang" {{ old('hasil_kualitas_manual') == 'Sedang' ? 'selected' : '' }}>
                                    Sedang</option>
                                <option value="Buruk" {{ old('hasil_kualitas_manual') == 'Buruk' ? 'selected' : '' }}>
                                    Buruk</option>
                            </select>
                            <p class="mt-1 text-xs text-gray-500">Kosongkan untuk menggunakan hasil klasifikasi otomatis
                            </p>
                        </div>
                    </div>
                @endif

                <!-- Catatan -->
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('catatan') border-red-500 @enderror"
                        placeholder="Catatan tambahan (opsional)">{{ old('catatan', $dataKaret->catatan) }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('karet.show', $dataKaret->karet_id) }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gray-700 border border-transparent rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
