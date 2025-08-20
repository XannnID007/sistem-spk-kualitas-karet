@extends('layouts.app')

@section('title', 'Detail Data Karet - Sistem Kualitas Karet')
@section('page-title', 'Detail Data Karet')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">{{ $dataKaret->kode_batch }}</h2>
            <p class="text-sm text-gray-600">Detail lengkap data kualitas karet</p>
        </div>
        <div class="flex items-center space-x-3">
            @if(auth()->user()->isAdmin() || $dataKaret->user_id == auth()->id())
            <a href="{{ route('karet.edit', $dataKaret->karet_id) }}" class="px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                <svg class="h-4 w-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Data
            </a>
            @endif
            <a href="{{ route('karet.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                Kembali
            </a>
        </div>
    </div>

    <!-- Classification Result Card -->
    <div class="bg-white rounded-lg shadow-sm border-l-4 {{ 
        $dataKaret->hasil_kualitas == 'Baik' ? 'border-green-500' : 
        ($dataKaret->hasil_kualitas == 'Sedang' ? 'border-yellow-500' : 'border-red-500') 
    }}">
        <div class="p-6">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-medium text-gray-900">Hasil Klasifikasi</h3>
                    <div class="mt-2 flex items-center space-x-4">
                        <span class="text-3xl font-bold {{ 
                            $dataKaret->hasil_kualitas == 'Baik' ? 'text-green-600' : 
                            ($dataKaret->hasil_kualitas == 'Sedang' ? 'text-yellow-600' : 'text-red-600') 
                        }}">
                            {{ $dataKaret->hasil_kualitas }}
                        </span>
                        <div>
                            <p class="text-sm text-gray-500">Tingkat Akurasi</p>
                            <div class="flex items-center space-x-2">
                                <div class="flex-1 bg-gray-200 rounded-full h-3 w-32">
                                    <div class="bg-gray-600 h-3 rounded-full" style="width: {{ $dataKaret->akurasi_prediksi }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900">{{ number_format($dataKaret->akurasi_prediksi, 1) }}%</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-center">
                    <div class="p-4 rounded-full {{ 
                        $dataKaret->hasil_kualitas == 'Baik' ? 'bg-green-100' : 
                        ($dataKaret->hasil_kualitas == 'Sedang' ? 'bg-yellow-100' : 'bg-red-100') 
                    }}">
                        <svg class="h-8 w-8 {{ 
                            $dataKaret->hasil_kualitas == 'Baik' ? 'text-green-600' : 
                            ($dataKaret->hasil_kualitas == 'Sedang' ? 'text-yellow-600' : 'text-red-600') 
                        }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            @if($dataKaret->hasil_kualitas == 'Baik')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            @elseif($dataKaret->hasil_kualitas == 'Sedang')
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z"></path>
                            @else
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            @endif
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Parameter Details -->
    <div class="bg-white rounded-lg shadow-sm">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-medium text-gray-900">Parameter Kualitas</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Elastisitas -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Elastisitas</h4>
                        <span class="text-lg font-bold text-gray-900">{{ number_format($dataKaret->elastisitas, 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-500 h-2 rounded-full" style="width: {{ $dataKaret->elastisitas }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($dataKaret->elastisitas >= 80)
                            <span class="text-green-600">Sangat Baik</span>
                        @elseif($dataKaret->elastisitas >= 60)
                            <span class="text-yellow-600">Baik</span>
                        @else
                            <span class="text-red-600">Kurang</span>
                        @endif
                    </p>
                </div>

                <!-- Ketebalan -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Ketebalan</h4>
                        <span class="text-lg font-bold text-gray-900">{{ number_format($dataKaret->ketebalan, 1) }} mm</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-purple-500 h-2 rounded-full" style="width: {{ min(100, ($dataKaret->ketebalan / 20) * 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($dataKaret->ketebalan >= 5 && $dataKaret->ketebalan <= 15)
                            <span class="text-green-600">Optimal</span>
                        @elseif($dataKaret->ketebalan >= 3)
                            <span class="text-yellow-600">Acceptable</span>
                        @else
                            <span class="text-red-600">Terlalu Tipis</span>
                        @endif
                    </p>
                </div>

                <!-- Kekuatan Tarik -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Kekuatan Tarik</h4>
                        <span class="text-lg font-bold text-gray-900">{{ number_format($dataKaret->kekuatan_tarik, 1) }} MPa</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ min(100, ($dataKaret->kekuatan_tarik / 30) * 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($dataKaret->kekuatan_tarik >= 20)
                            <span class="text-green-600">Sangat Kuat</span>
                        @elseif($dataKaret->kekuatan_tarik >= 15)
                            <span class="text-yellow-600">Kuat</span>
                        @else
                            <span class="text-red-600">Lemah</span>
                        @endif
                    </p>
                </div>

                <!-- Ketahanan Suhu -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Ketahanan Suhu</h4>
                        <span class="text-lg font-bold text-gray-900">{{ number_format($dataKaret->ketahanan_suhu, 0) }}°C</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-500 h-2 rounded-full" style="width: {{ min(100, ($dataKaret->ketahanan_suhu / 200) * 100) }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($dataKaret->ketahanan_suhu >= 150)
                            <span class="text-green-600">Tahan Panas Tinggi</span>
                        @elseif($dataKaret->ketahanan_suhu >= 100)
                            <span class="text-yellow-600">Tahan Panas Sedang</span>
                        @else
                            <span class="text-red-600">Kurang Tahan Panas</span>
                        @endif
                    </p>
                </div>

                <!-- Kadar Air -->
                <div class="bg-gray-50 rounded-lg p-4 md:col-span-2">
                    <div class="flex items-center justify-between mb-2">
                        <h4 class="text-sm font-medium text-gray-700">Kadar Air</h4>
                        <span class="text-lg font-bold text-gray-900">{{ number_format($dataKaret->kadar_air, 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-cyan-500 h-2 rounded-full" style="width: {{ $dataKaret->kadar_air }}%"></div>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        @if($dataKaret->kadar_air <= 5)
                            <span class="text-green-600">Sangat Kering (Baik)</span>
                        @elseif($dataKaret->kadar_air <= 10)
                            <span class="text-yellow-600">Sedang</span>
                        @else
                            <span class="text-red-600">Terlalu Basah</span>
                        @endif
                        - Semakin rendah semakin baik
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Information -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Metadata -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Informasi Data</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Kode Batch:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $dataKaret->kode_batch }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Operator:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $dataKaret->user->nama }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Tanggal Input:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $dataKaret->created_at->format('d/m/Y H:i') }}</span>
                </div>
                @if($dataKaret->updated_at != $dataKaret->created_at)
                <div class="flex justify-between">
                    <span class="text-sm text-gray-500">Terakhir Diupdate:</span>
                    <span class="text-sm font-medium text-gray-900">{{ $dataKaret->updated_at->format('d/m/Y H:i') }}</span>
                </div>
                @endif
            </div>
        </div>

        <!-- Catatan -->
        <div class="bg-white rounded-lg shadow-sm">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Catatan</h3>
            </div>
            <div class="p-6">
                @if($dataKaret->catatan)
                    <p class="text-sm text-gray-900">{{ $dataKaret->catatan }}</p>
                @else
                    <p class="text-sm text-gray-500 italic">Tidak ada catatan tambahan</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection