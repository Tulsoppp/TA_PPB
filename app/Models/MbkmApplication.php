<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MbkmApplication extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'converted_courses' => 'array',
        'approved_at' => 'datetime',
        'advisor_approved_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function advisorApprover(): BelongsTo
    {
        return $this->belongsTo(User::class, 'advisor_approved_by');
    }
}
