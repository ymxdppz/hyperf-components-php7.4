<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: Result.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/6/30
 * Time: 下午2:10
 */

namespace App\Lib\_Result;

use Hyperf\Utils\Context;

/**
 * 协程结果集封装
 * Class Result
 * @package App\Lib\_Result
 */
class Result
{
    const RESULT = [
        'code'   => 200,
        'msg'    => 'ok',
        'status' => true,
        'data'   => []
    ];

    private string $key = 'ResponseResult';

    /**
     * 获取标准的返回格式
     * @return array
     */
    public function getResult(): array
    {
        return Context::getOrSet($this->key, self::RESULT);
    }

    /**
     * 重置返回结果对象
     * @return Result
     */
    public function resetResult(): Result
    {
        Context::set($this->key, self::RESULT);
        return $this;
    }

    /**
     * 设置错误码和错误信息
     * @param $errorCode
     * @param $errorInfo
     * @return Result
     */
    public function setErrorInfo($errorCode, $errorInfo): Result
    {
        $isExist = Context::has($this->key);
        if ($isExist) {
            $value = Context::get($this->key);
        } else {
            $value = self::RESULT;
        }
        $value['code'] = $errorCode;
        $value['msg'] = $errorInfo;
        $value['status'] = false;
        Context::set($this->key, $value);

        return $this;
    }

    /**
     * 设置数据
     * @param $data
     * @return $this
     */
    public function setData($data): Result
    {
        $isExist = Context::has($this->key);
        if ($isExist) {
            $value = Context::get($this->key);
        } else {
            $value = self::RESULT;
        }
        $value['data'] = $data;
        Context::set($this->key, $value);

        return $this;
    }

    /**
     * 添加额外Key-Value
     * @param $key
     * @param $values
     * @return $this
     */
    public function addKey($key, $values): Result
    {
        $isExist = Context::has($this->key);
        if ($isExist) {
            $value = Context::get($this->key);
        } else {
            $value = self::RESULT;
        }
        $value[$key] = $values;
        Context::set($this->key, $value);

        return $this;
    }
}