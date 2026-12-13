<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'user_id',
        'answer_link',
        'file_path',
        'original_filename',
        'notes',
        'grade',
        'is_on_time',
        'submitted_at',
    ];

    protected $casts = [
        'is_on_time' => 'boolean',
        'submitted_at' => 'datetime',
    ];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->oldest();
    }
}