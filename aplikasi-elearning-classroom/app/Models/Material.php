<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'title',
        'content',
        'type',
        'link_url',
        'deadline',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    public function submissions()
    {
        return $this->hasMany(Submission::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class)->oldest();
    }

    public function completedByUsers()
    {
        return $this->belongsToMany(User::class, 'material_user')
                    ->withPivot('completed_at');
    }
}