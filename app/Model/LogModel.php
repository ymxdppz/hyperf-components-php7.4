<?php
declare(strict_types=1);
/**
 * Created by PhpStorm
 * User 有梦想的皮皮猪
 * Date 2021/12/2  14:30
 */

namespace App\Model;

/**
 * Class LogModel
 * @package App\Model
 * @property int $id
 * @property string $order_id
 * @property string $user_id
 * @property string $code
 * @property string $result
 * @property string $status
 * @property string $create_time
 * @property string $modify_time
 */
class LogModel extends Model
{
    const CREATED_AT = 'create_time';

    const UPDATED_AT = 'modify_time';

    /**
     * 表名称
     * @var string
     */
    protected $table = 'log';

    /**
     * 允许被批量赋值的字段集合
     * @var array
     */
    protected $guarded = [];

    /**
     * 数据格式化配置
     * @var array
     */
    protected $casts = [
        'id'          => 'integer',
        'create_time' => 'Y-m-d H:i:s',
        'modify_time' => 'Y-m-d H:i:s'
    ];

    /**
     * 时间格式
     * @var string
     */
    protected $dateFormat = 'Y-m-d H:i:s';
}