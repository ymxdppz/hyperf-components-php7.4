<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: Tool.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 上午10:45
 */

namespace App\Lib\_Tool;


class Tool
{
    /**
     * 获取当前毫秒时间
     * @return string
     */
    public static function getMilliseconds(): string
    {
        list($t1, $t2) = explode(' ', microtime());
        return (string)sprintf('%.0f', (floatval($t1) + floatval($t2)) * 1000);
    }

    /**
     * 今天剩余秒数
     * @return int
     */
    public static function todayLeftSeconds(): int
    {
        return strtotime(date('Y-m-d 23:59:59')) - time();
    }

    /**
     * 创建目录
     * @param string $path
     * @param int $model
     * @return bool
     */
    public static function createPath(string $path, int $model = 0755): bool
    {
        if (is_dir($path)) {
            return true;
        }
        return mkdir(iconv('GBK', 'UTF-8', $path), $model);
    }

    /**
     * 二维数组排序
     * @param array $arr
     * @param string $key
     * @param int $sort
     * @return array
     */
    public static function arraySortedByColumn(array $arr, string $key, $sort = SORT_DESC): array
    {
        $keysValue = [];
        foreach ($arr as $k => $v) {
            $keysValue[$k] = $v[$key];
        }
        array_multisort($keysValue, $sort, $arr);
        return $arr;
    }
}