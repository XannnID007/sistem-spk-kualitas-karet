<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KualitasKaret extends Model
{
    use HasFactory;

    protected $table = 'kualitas_karet';
    protected $primaryKey = 'karet_id';

    protected $fillable = [
        'kode_batch',
        'elastisitas',
        'ketebalan',
        'kekuatan_tarik',
        'ketahanan_suhu',
        'kadar_air',
        'hasil_kualitas',
        'akurasi_prediksi',
        'user_id',
        'catatan',
    ];

    protected $casts = [
        'elastisitas' => 'decimal:2',
        'ketebalan' => 'decimal:2',
        'kekuatan_tarik' => 'decimal:2',
        'ketahanan_suhu' => 'decimal:2',
        'kadar_air' => 'decimal:2',
        'akurasi_prediksi' => 'decimal:2',
    ];

    /**
     * Get the user that created this record
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Scope untuk filter berdasarkan kualitas
     */
    public function scopeByKualitas($query, $kualitas)
    {
        return $query->where('hasil_kualitas', $kualitas);
    }

    /**
     * Scope untuk filter berdasarkan user (untuk operator)
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Decision Tree Algorithm - Simple implementation
     */
    public static function klasifikasiKualitas($data)
    {
        // Simple decision tree rules based on parameters
        $elastisitas = $data['elastisitas'];
        $ketebalan = $data['ketebalan'];
        $kekuatan_tarik = $data['kekuatan_tarik'];
        $ketahanan_suhu = $data['ketahanan_suhu'];
        $kadar_air = $data['kadar_air'];

        $score = 0;
        $confidence = 0;

        // Rule 1: Elastisitas (weight 25%)
        if ($elastisitas >= 80) {
            $score += 25;
        } elseif ($elastisitas >= 60) {
            $score += 15;
        } else {
            $score += 5;
        }

        // Rule 2: Kekuatan Tarik (weight 25%)
        if ($kekuatan_tarik >= 20) {
            $score += 25;
        } elseif ($kekuatan_tarik >= 15) {
            $score += 15;
        } else {
            $score += 5;
        }

        // Rule 3: Ketahanan Suhu (weight 20%)
        if ($ketahanan_suhu >= 150) {
            $score += 20;
        } elseif ($ketahanan_suhu >= 100) {
            $score += 12;
        } else {
            $score += 4;
        }

        // Rule 4: Ketebalan (weight 15%)
        if ($ketebalan >= 5 && $ketebalan <= 15) {
            $score += 15;
        } elseif ($ketebalan >= 3) {
            $score += 10;
        } else {
            $score += 3;
        }

        // Rule 5: Kadar Air (weight 15%) - lower is better
        if ($kadar_air <= 5) {
            $score += 15;
        } elseif ($kadar_air <= 10) {
            $score += 10;
        } else {
            $score += 3;
        }

        // Determine quality based on total score
        if ($score >= 80) {
            $kualitas = 'Baik';
            $confidence = min(95, $score + 10);
        } elseif ($score >= 60) {
            $kualitas = 'Sedang';
            $confidence = min(85, $score + 5);
        } else {
            $kualitas = 'Buruk';
            $confidence = min(75, $score);
        }

        return [
            'hasil_kualitas' => $kualitas,
            'akurasi_prediksi' => $confidence
        ];
    }
}
