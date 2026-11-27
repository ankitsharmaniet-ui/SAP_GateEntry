<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;


class GateEntry extends Model
{
    protected $fillable = [
        'gate_entry_no',
        'gate_no',
        'movement_type',
        'entry_type',
        'entry_date',
        'party_code',
        'party_name',
        'vehicle_number',
        'driver_name',
        'driver_mobile',
        'document_type',
        'document_number',
        'document_date',
        'remarks',
        'status',
        'exit_date',
        'exit_verified_by',
        'sap_doc_entry',
        'sap_doc_num',
        'sap_sync_status',
        'sap_sync_message',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'datetime',
            'document_date' => 'date',
            'exit_date' => 'datetime',
        ];
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(GateEntryAttachment::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function exitVerifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exit_verified_by');
    }
    public function items()
    {
        return $this->hasMany(GateEntryItem::class, 'gate_entry_id');
    }
    public function grpos()
    {
        return $this->hasMany(GateEntryGrpo::class);
    }

    public function deliveryNotes()
        {
            return $this->hasMany(
                \App\Models\DeliveryNoteLog::class,
                'gate_entry_id'
            );
        }
    public function invoices()
        {
            return $this->hasMany(
                InvoiceLog::class,
                'gate_entry_id'
            );
        }

}
