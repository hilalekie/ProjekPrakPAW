<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'avatar',
        'role',
        'identity_number',
        'prodi',
        'jenjang',
        'fakultas',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Kelas yang dibuat langsung oleh pengajar
    public function ownedClassrooms()
    {
        return $this->hasMany(Classroom::class);
    }

    // Semua kelas yang diikuti (baik sebagai murid maupun co_teacher)
    public function joinedClassrooms()
    {
        return $this->belongsToMany(Classroom::class, 'classroom_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Materi yang sudah ditandai selesai oleh murid
    public function completedMaterials()
    {
        return $this->belongsToMany(Material::class, 'material_user')
                    ->withPivot('completed_at');
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Statistik ketepatan waktu & Gelar Unik Murid
    public function getPunctualityStatsAttribute(): array
    {
        $total = $this->submissions()->count();
        if ($total === 0) {
            return [
                'total' => 0,
                'on_time' => 0,
                'rate' => 0,
                'title' => 'Belum Ada Tugas',
                'description' => 'Kumpulkan tugas pertamamu untuk meraih gelar.',
                'badge_color' => 'bg-slate-100 text-slate-700 border-slate-200',
            ];
        }

        $onTime = $this->submissions()->where('is_on_time', true)->count();
        $rate = (int) round(($onTime / $total) * 100);

        if ($rate >= 90) {
            $title = 'Sang Penakluk Deadline';
            $desc = 'Konsistensi pengumpulan sangat tinggi.';
            $color = 'bg-emerald-50 text-emerald-700 border-emerald-200';
        } elseif ($rate >= 75) {
            $title = 'Pejuang Konsisten';
            $desc = 'Mayoritas tugas dikumpulkan tepat waktu.';
            $color = 'bg-blue-50 text-blue-700 border-blue-200';
        } elseif ($rate >= 50) {
            $title = 'Pengejar Waktu';
            $desc = 'Tingkatkan ketepatan waktu pengumpulan.';
            $color = 'bg-amber-50 text-amber-700 border-amber-200';
        } else {
            $title = 'Perlu Evaluasi Waktu';
            $desc = 'Banyak tugas melewati tenggat waktu.';
            $color = 'bg-rose-50 text-rose-700 border-rose-200';
        }

        return [
            'total' => $total,
            'on_time' => $onTime,
            'rate' => $rate,
            'title' => $title,
            'description' => $desc,
            'badge_color' => $color,
        ];
    }
}