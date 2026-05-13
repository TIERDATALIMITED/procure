<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Contracts\Auditable;

class inventory_items extends Model implements Auditable
{
    use \OwenIt\Auditing\Auditable;
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'pack_size', 
        'pieces',
        'item_name',
        'product_code',
        'opening_stock',
        'available_balance',
        'reorder_level',
        'initial_cost',
        'currency',
        'image_file_path',
        'description',
        'expiration_date',
        'user_id',
        'warehouse_id',
        'qb_vendor_id',
        'inventory_group_id',
        'uom',
        'has_skus',
    ];
}
