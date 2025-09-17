<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemReport extends Model
{
    protected $table = 'system_report';
    protected $primaryKey = 'id';
    public $timestamps = false; // 表里是 create_time / update_time
}
