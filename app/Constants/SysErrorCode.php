<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: SysErrorCode.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/6/30
 * Time: 下午2:03
 */

namespace App\Constants;


use Hyperf\Constants\AbstractConstants;
use Hyperf\Constants\Annotation\Constants;

/**
 * 系统错误码
 * Class SysErrorCode
 * @package App\Constants
 * @Constants
 * @method static getMessage(int $sysErrCode)
 */
class SysErrorCode extends AbstractConstants
{
    /**
     * @Message("API地址错误或HTTP方法错误，请检查 :(")
     */
    const ROUTE_NOT_FOUND = 9902;

    /**
     * @Message("HTTP方法错误，请检查 :(")
     */
    const HTTP_METHOD_ERR = 9903;

    /**
     * @Message("数据验证失败，原因如下：")
     */
    const VALIDATE_ERROR = 9904;

    /**
     * @Message("该条件下资源不存在，请检查 :(")
     */
    const MODEL_NOT_FOUND = 9905;

    /**
     * @Message("系统繁忙，请稍后尝试 :(")
     */
    const SYSTEM_ERROR = 9906;
}