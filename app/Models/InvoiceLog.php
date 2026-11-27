<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InvoiceLog extends Model
{
    protected $table = 'invoice_logs';

    protected $fillable = [
        'gate_entry_id',
        'sap_doc_entry',
        'invoice_number',
        'customer_code',
        'customer_name',
        'doc_date',
        'status',
        'error_message',
    ];

    protected $casts = [
        'doc_date' => 'date',
    ];

    public function gateEntry(): BelongsTo
    {
        return $this->belongsTo(GateEntry::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
