<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemNewcate extends Model
{
    protected $table = 'system_newcate';
    protected $primaryKey = 'id';
    public $timestamps = false; // 使用你表里的 create_time / update_time

    protected $fillable = [
        'pid','name','icon','position','status','is_del','create_time','update_time',
    ];

    // 便捷作用域：仅未删除
    public function scopeNotDeleted($q) { return $q->where('is_del', 0); }

    public function parent()   { return $this->belongsTo(self::class, 'pid'); }
    public function children() { return $this->hasMany(self::class, 'pid'); }
}
