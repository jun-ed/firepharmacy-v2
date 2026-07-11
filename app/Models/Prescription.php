<?php

declare(strict_types=1);

namespace App\Models;

use App\Enums\PrescriptionStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Prescription extends Model
{
    protected $table = 'tbl_Prescriptions';

    protected $fillable = [
        'nUserID', 'nOrderID', 'sFilePath', 'sDoctorName', 'sPatientName',
        'sNotes', 'sStatus', 'nReviewedBy', 'sReviewNote', 'dtReviewedAt',
    ];

    protected $casts = [
        'sStatus'      => PrescriptionStatus::class,
        'dtReviewedAt' => 'datetime',
    ];

    public function User(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nUserID');
    }

    public function Order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'nOrderID');
    }

    public function Reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nReviewedBy');
    }

    /** Prescriptions awaiting pharmacist review. */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('sStatus', PrescriptionStatus::Pending->value);
    }
}
