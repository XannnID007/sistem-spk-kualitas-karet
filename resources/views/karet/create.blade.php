@extends('layouts.app')

@section('title', 'Input Data Karet - Sistem Kualitas Karet')
@section('page-title', 'Input Data Karet')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Form Input Data Kualitas Karet</h3>
                <p class="mt-1 text-sm text-gray-600">Masukkan parameter kualitas karet untuk mendapatkan hasil klasifikasi
                    otomatis</p>
            </div>

            <form method="POST" action="{{ route('karet.store') }}" class="p-6 space-y-6">
                @csrf

                <!-- Kode Batch -->
                <div>
                    <label for="kode_batch" class="block text-sm font-medium text-gray-700 mb-1">
                        Kode Batch <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="kode_batch" id="kode_batch" value="{{ old('kode_batch') }}"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kode_batch') border-red-500 @enderror"
                        placeholder="Contoh: BATCH-001" required>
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
                        <input type="number" name="elastisitas" id="elastisitas" value="{{ old('elastisitas') }}"
                            step="0.01" min="0" max="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('elastisitas') border-red-500 @enderror"
                            placeholder="0-100" required>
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
                        <input type="number" name="ketebalan" id="ketebalan" value="{{ old('ketebalan') }}" step="0.01"
                            min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('ketebalan') border-red-500 @enderror"
                            placeholder="Contoh: 5.5" required>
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
                        <input type="number" name="kekuatan_tarik" id="kekuatan_tarik" value="{{ old('kekuatan_tarik') }}"
                            step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kekuatan_tarik') border-red-500 @enderror"
                            placeholder="Contoh: 25.5" required>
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
                        <input type="number" name="ketahanan_suhu" id="ketahanan_suhu" value="{{ old('ketahanan_suhu') }}"
                            step="0.01" min="0"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('ketahanan_suhu') border-red-500 @enderror"
                            placeholder="Contoh: 150" required>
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
                        <input type="number" name="kadar_air" id="kadar_air" value="{{ old('kadar_air') }}" step="0.01"
                            min="0" max="100"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('kadar_air') border-red-500 @enderror"
                            placeholder="Contoh: 8.5" required>
                        @error('kadar_air')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-xs text-gray-500">Rentang: 0-100% (semakin rendah semakin baik)</p>
                    </div>
                </div>

                <!-- Catatan -->
                <div>
                    <label for="catatan" class="block text-sm font-medium text-gray-700 mb-1">Catatan</label>
                    <textarea name="catatan" id="catatan" rows="3"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-transparent @error('catatan') border-red-500 @enderror"
                        placeholder="Catatan tambahan (opsional)">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Information Box -->
                <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                    <div class="flex">
                        <svg class="h-5 w-5 text-blue-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-blue-800">Informasi</h3>
                            <div class="mt-2 text-sm text-blue-700">
                                <p>Sistem akan secara otomatis mengklasifikasikan kualitas karet berdasarkan algoritma
                                    Decision Tree dengan parameter:</p>
                                <ul class="mt-1 list-disc list-inside space-y-1">
                                    <li>Elastisitas ≥80% = Sangat Baik</li>
                                    <li>Kekuatan Tarik ≥20 MPa = Sangat Baik</li>
                                    <li>Ketahanan Suhu ≥150°C = Sangat Baik</li>
                                    <li>Ketebalan 5-15mm = Optimal</li>
                                    <li>Kadar Air ≤5% = Sangat Baik</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end space-x-4 pt-4 border-t border-gray-200">
                    <a href="{{ route('karet.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gray-700 border border-transparent rounded-md hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Simpan & Klasifikasi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Real-time quality preview (optional enhancement)
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = ['elastisitas', 'ketebalan', 'kekuatan_tarik', 'ketahanan_suhu', 'kadar_air'];

            inputs.forEach(function(inputId) {
                document.getElementById(inputId).addEventListener('input', function() {
                    // You can add real-time preview calculation here if needed
                    updateQualityPreview();
                });
            });

            function updateQualityPreview() {
                // Optional: Real-time preview of quality classification
                const elastisitas = parseFloat(document.getElementById('elastisitas').value) || 0;
                const ketebalan = parseFloat(document.getElementById('ketebalan').value) || 0;
                const kekuatan_tarik = parseFloat(document.getElementById('kekuatan_tarik').value) || 0;
                const ketahanan_suhu = parseFloat(document.getElementById('ketahanan_suhu').value) || 0;
                const kadar_air = parseFloat(document.getElementById('kadar_air').value) || 0;

                // Simple scoring logic (same as in model)
                let score = 0;

                // Elastisitas (25%)
                if (elastisitas >= 80) score += 25;
                else if (elastisitas >= 60) score += 15;
                else score += 5;

                // Kekuatan Tarik (25%)
                if (kekuatan_tarik >= 20) score += 25;
                else if (kekuatan_tarik >= 15) score += 15;
                else score += 5;

                // Ketahanan Suhu (20%)
                if (ketahanan_suhu >= 150) score += 20;
                else if (ketahanan_suhu >= 100) score += 12;
                else score += 4;

                // Ketebalan (15%)
                if (ketebalan >= 5 && ketebalan <= 15) score += 15;
                else if (ketebalan >= 3) score += 10;
                else score += 3;

                // Kadar Air (15%)
                if (kadar_air <= 5) score += 15;
                else if (kadar_air <= 10) score += 10;
                else score += 3;

                // Determine quality
                let quality = '';
                let color = '';
                if (score >= 80) {
                    quality = 'Baik';
                    color = 'text-green-600';
                } else if (score >= 60) {
                    quality = 'Sedang';
                    color = 'text-yellow-600';
                } else {
                    quality = 'Buruk';
                    color = 'text-red-600';
                }

                // Show preview if all fields have values
                if (elastisitas > 0 && ketebalan > 0 && kekuatan_tarik > 0 && ketahanan_suhu > 0 && kadar_air >=
                    0) {
                    showQualityPreview(quality, score, color);
                } else {
                    hideQualityPreview();
                }
            }

            function showQualityPreview(quality, score, color) {
                // Remove existing preview
                const existingPreview = document.getElementById('quality-preview');
                if (existingPreview) {
                    existingPreview.remove();
                }

                // Create preview element
                const preview = document.createElement('div');
                preview.id = 'quality-preview';
                preview.className = 'bg-gray-50 border border-gray-200 rounded-md p-3 mt-4';
                preview.innerHTML = `
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-600">Preview Klasifikasi:</span>
                <div class="text-right">
                    <span class="text-sm font-medium ${color}">${quality}</span>
                    <div class="text-xs text-gray-500">Skor: ${score}/100</div>
                </div>
            </div>
        `;

                // Insert before action buttons
                const actionButtons = document.querySelector('.border-t.border-gray-200');
                actionButtons.parentNode.insertBefore(preview, actionButtons);
            }

            function hideQualityPreview() {
                const existingPreview = document.getElementById('quality-preview');
                if (existingPreview) {
                    existingPreview.remove();
                }
            }
        });
    </script>
@endsection
