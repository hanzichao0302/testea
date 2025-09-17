<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemMessage extends Model
{
    protected $table = 'system_message';
    protected $primaryKey = 'id';
    public $timestamps = false; // 表里用的是 create_time / update_time
}
