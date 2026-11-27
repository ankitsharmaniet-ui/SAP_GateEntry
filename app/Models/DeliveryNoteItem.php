<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeliveryNoteItem extends Model
{
    protected $table = 'delivery_note_items';

    protected $fillable = [
        'delivery_note_log_id',
        'line_num',
        'item_code',
        'item_name',
        'quantity',
        'unit',
        'uom_code',
    ];

    public function deliveryNote(): BelongsTo
    {
        return $this->belongsTo(
            DeliveryNoteLog::class,
            'delivery_note_log_id'
        );
    }
}
