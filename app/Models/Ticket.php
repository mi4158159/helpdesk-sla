<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon; // PENTING: Import Carbon buat mainan waktu

class Ticket extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Casting supaya deadline dibaca sebagai Object Tanggal, bukan text biasa
    protected $casts = [
        'deadline_at' => 'datetime',
    ];

    // AKSESOR AJAIB: Buat ngecek apakah tiket sudah telat (Overdue)
    // Cara panggil di view nanti: $ticket->is_overdue
    public function getIsOverdueAttribute()
    {
        // Jika status belum Done DAN Waktu Sekarang > Deadline
        if ($this->status != 'Done' && Carbon::now()->greaterThan($this->deadline_at)) {
            return true;
        }
        return false;
    }

    // Helper buat sisa waktu (Human Readable)
    public function getTimeRemainingAttribute()
    {
        if ($this->status == 'Done') return 'Selesai';

        return Carbon::now()->diffForHumans($this->deadline_at, [
            'syntax' => Carbon::DIFF_RELATIVE_TO_NOW,
            'parts' => 2
        ]);
    }
}