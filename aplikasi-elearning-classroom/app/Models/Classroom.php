<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $fillable = ['user_id', 'name', 'description', 'class_code'];

    public function teacher()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }
}
