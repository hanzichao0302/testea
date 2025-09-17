<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SystemLicenceGame extends Model
{
    /**
     * ⚠️ 表名说明：
     * - 如果你的数据库连接里 **已经配置了前缀**（例如 prefix= "ea8_"），
     *   这里的 $table 就不要再写前缀，写成 "system_licence_game"。
     * - 如果数据库连接 **没有** 配置前缀，就保持 "ea8_system_licence_game"。
     *
     * 之前你遇到的 "ea8_ea8_system_licence_game 不存在" 错误，
     * 就是因为“连接前缀 + 模型表名”双重加前缀导致的。
     */
    // 若连接里有 prefix=ea8_，请改成：protected $table = 'system_licence_game';
    protected $table = 'system_licence_game';

    protected $primaryKey = 'id';

    /** 本表没有 Laravel 默认的 created_at / updated_at 字段 */
    public $timestamps = false;

    /** 允许批量写入的字段 */
    protected $fillable = [
        'game_name',
        'licence_website',
        'licence_level',
        'licence_version',
        'licence_startday',
        'licence_endday',
        'licence_number',
        'sign_date',
        'contact',
        'qq',
        'mobile',
        'address',
        'status',
        'is_delete',
        'create_time',
        'update_time',
        'contract_number',
        'licence_entity',
        'company_name',
        'licence_category'
    ];

    /** 默认值 */
    protected $attributes = [
        'status'    => 1,
        'is_delete' => 0,
    ];

    /**
     * 类型转换：
     * - 这样从数据库取出来 JSON 返回时，日期会是你想要的字符串格式
     *  （避免变成 2025-09-06T08:33:50.000000Z 这种 ISO 格式）
     */
    protected $casts = [
        'licence_startday' => 'date:Y-m-d',
        'licence_endday'   => 'date:Y-m-d',
        'sign_date'        => 'date:Y-m-d',
        'create_time'      => 'datetime:Y-m-d H:i:s',
        'update_time'      => 'datetime:Y-m-d H:i:s',
        'status'           => 'integer',
        'is_delete'        => 'integer',
    ];

    /** 常用查询作用域：未删除 */
    public function scopeNotDeleted($query)
    {
        return $query->where('is_delete', 0);
    }
}
