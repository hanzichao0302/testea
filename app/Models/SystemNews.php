<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemNews extends Model
{
    protected $table = 'system_news';
    protected $primaryKey = 'id';
    public $timestamps = false; // 使用 create_time / update_time

    protected $fillable = [
        'title','subtitle','content','category_id','author','source','cover_image',
        'view_count','status','top_weight','publish_time','create_time','update_time',
    ];

    protected $casts = [
        'publish_time' => 'datetime',
        'create_time'  => 'datetime',
        'update_time'  => 'datetime',
    ];
}
