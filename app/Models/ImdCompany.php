<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImdCompany extends Model
{
    use SoftDeletes;

    protected $table = 'imd_companies';

    protected $fillable = [
        'imd',
        'description',
        'commission',
        'status',
        'created_by',
        'modified_by',
        'deleted_by',
    ];

    protected $casts = [
        'commission' => 'decimal:2',
        'status' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function modifier()
    {
        return $this->belongsTo(User::class, 'modified_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
