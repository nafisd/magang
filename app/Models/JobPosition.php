<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobPosition extends Model
{
    protected $fillable = ['dept_id', 'posisi', 'quota', 'deskripsi'];

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id');
    }

    public function applicants()
    {
        return $this->hasMany(Applicant::class, 'lowongan_id');
    }
}