<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'schedule',
        'room',
        'class_code',
        'banner_color',
    ];

    // Pengajar utama (pembuat kelas)
    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Semua anggota pivot (murid + co-teacher)
    public function members()
    {
        return $this->belongsToMany(User::class, 'classroom_user')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Daftar murid saja
    public function students()
    {
        return $this->belongsToMany(User::class, 'classroom_user')
                    ->wherePivot('role', 'student')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    // Daftar rekan pengajar (co-teacher)
    public function coTeachers()
    {
        return $this->belongsToMany(User::class, 'classroom_user')
                    ->wherePivot('role', 'co_teacher')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function materials()
    {
        return $this->hasMany(Material::class)->latest();
    }

    // Cek apakah user adalah pengajar utama atau co-teacher kelas ini
    public function isTeacher(User $user): bool
    {
        if ($this->user_id === $user->id) {
            return true;
        }
        return $this->coTeachers()->where('users.id', $user->id)->exists();
    }

    // Hitung persentase progres belajar murid pada kelas ini
    public function getStudentProgress(User $student): array
    {
        $materials = $this->materials;
        $totalItems = $materials->count();

        if ($totalItems === 0) {
            return ['completed' => 0, 'total' => 0, 'percentage' => 0];
        }

        $completedMaterialIds = $student->completedMaterials()
            ->whereIn('materials.id', $materials->pluck('id'))
            ->pluck('materials.id')
            ->toArray();

        $submittedTaskIds = $student->submissions()
            ->whereIn('material_id', $materials->where('type', 'tugas')->pluck('id'))
            ->pluck('material_id')
            ->toArray();

        $doneCount = 0;
        foreach ($materials as $item) {
            if ($item->type === 'tugas') {
                if (in_array($item->id, $submittedTaskIds)) {
                    $doneCount++;
                }
            } else {
                if (in_array($item->id, $completedMaterialIds)) {
                    $doneCount++;
                }
            }
        }

        return [
            'completed' => $doneCount,
            'total' => $totalItems,
            'percentage' => (int) round(($doneCount / $totalItems) * 100),
        ];
    }
}