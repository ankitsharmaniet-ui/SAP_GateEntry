<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GateEntryAttachment extends Model
{
    protected $fillable = [
        'gate_entry_id',
        'file_path',
        'file_name',
        'file_type',
        'uploaded_by',
    ];

    public function gateEntry(): BelongsTo
    {
        return $this->belongsTo(GateEntry::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
