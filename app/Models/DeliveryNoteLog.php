<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DeliveryNoteLog extends Model
{
    protected $table = 'delivery_note_logs';

    protected $fillable = [
        'gate_entry_id',
        'sap_doc_entry',
        'delivery_note_number',
        'customer_code',
        'customer_name',
        'status',
        'error_message',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(
            DeliveryNoteItem::class,
            'delivery_note_log_id'
        );
    }

    public function gateEntry(): BelongsTo
    {
        return $this->belongsTo(
            GateEntry::class,
            'gate_entry_id'
        );
    }
}
