<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\Traits\HasActive;

class DriverRule extends Model
{
    use HasFactory, SoftDeletes, HasActive;

    protected $table = 'driver_rules';

    protected $fillable = [
        'title',
        'description',
        'active',
        'created_by',
    ];

    public $includes = [];
}
