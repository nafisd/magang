<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $fillable = ['name'];

    public function jobPositions()
    {
        return $this->hasMany(JobPosition::class, 'dept_id', 'id');
    }
    public function applicant()
    {
        return $this->hasManyThrough(
            Applicant::class,
            JobPosition::class,
            'dept_id', // Foreign key on job_positions table
            'lowongan_id', // Foreign key on applicants table
            'id', // Local key on departments table
            'id' // Local key on job_positions table
        );
    }
}
