<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemBanner extends Model
{
    protected $table = 'system_banner';
    protected $primaryKey = 'id';
    public $timestamps = false; // 使用 create_time / update_time

    // 如需软删标记，可在控制器里用 is_delete=0 过滤
}
