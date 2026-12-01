<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GateEntryItem extends Model
{
    protected $fillable = [
        'gate_entry_id',
        'doc_entry',
        'line_num',
        'item_code',
        'item_name',
        'quantity',
        'update_quantity',
        'open_quantity',
        'price',
        'status',
    ];
}
