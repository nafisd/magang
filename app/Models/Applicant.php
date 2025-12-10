<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Applicant extends Model
{
    use HasFactory;

    protected $table = 'applicant';

    protected $fillable = [
        'user_id',
        'lowongan_id',
        'status',
        'cv_path',
        'note',
    ];

    /**
     * User yang mengajukan lamaran.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke lowongan pekerjaan.
     */
    public function lowongan()
    {
        return $this->belongsTo(JobPosition::class, 'lowongan_id');
    }

    /**
     * Label status (Accessor)
     *
     * P = Pending
     * A = Approved
     * R = Rejected
     */
    public function getStatusLabelAttribute()
    {
        return match ($this->status) {
            'P' => 'Pending',
            'A' => 'Approved',
            'R' => 'Rejected',
            default => 'Unknown',
        };
    }
}
