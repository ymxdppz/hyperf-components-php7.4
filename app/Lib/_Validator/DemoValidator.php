<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: DemoValidator.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 上午11:03
 */

namespace App\Lib\_Validator;


class DemoValidator extends BaseValidator
{
    public static function demo(array $data, $message = []): bool
    {
        $rules = [
            'avatar'   => ['required', 'url'],
            'nick'     => ['required'],
            'gender'   => ['required', 'numeric'],
            'country'  => ['required'],
            'province' => ['required'],
        ];

        $message = empty($message) ? [
            'avatar.required'   => '头像地址必填',
            'avatar.url'        => '头像地址非法',
            'nick.required'     => '昵称必填',
            'gender.required'   => '性别必填',
            'gender.numeric'    => '性别格式必须为数字',
            'country.required'  => '国家必填',
            'province.required' => '省份必填',
        ] : [];

        return self::make($data, $rules, $message);
    }
}