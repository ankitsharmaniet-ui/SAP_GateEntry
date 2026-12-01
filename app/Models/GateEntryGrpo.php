<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GateEntryGrpo extends Model
{
    protected $fillable = [
        'gate_entry_id',
        'sap_doc_entry',
        'sap_doc_num',
        'po_doc_entry',
        'po_doc_num',
        'status',
        'request_payload',
        'response_payload',
        'error_message',
    ];

    protected $casts = [
        'request_payload' => 'array',
        'response_payload' => 'array',
    ];

    public function gateEntry()
    {
        return $this->belongsTo(GateEntry::class);
    }
}
