<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    protected $table = 'invoice_items';

    protected $fillable = [
        'invoice_log_id',
        'line_num',
        'item_code',
        'item_description',
        'quantity',
        'unit',
        'uom_code',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(InvoiceLog::class, 'invoice_log_id');
    }
}
