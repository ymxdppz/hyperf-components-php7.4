<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: DriverFactory.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 下午6:18
 */

namespace App\Queue;


use Hyperf\AsyncQueue\Driver\DriverFactory as HyperfDriverFactory;
use Hyperf\AsyncQueue\Driver\DriverInterface;
use Hyperf\Utils\ApplicationContext;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class DriverFactory
{
    /**
     * 获取指定队列实例
     * @param string $queueName
     * @return DriverInterface
     * @throws ContainerExceptionInterface
     * @throws NotFoundExceptionInterface
     */
    public static function getDriverInstance(string $queueName): DriverInterface
    {
        return ApplicationContext::getContainer()->get(HyperfDriverFactory::class)->get($queueName);
    }
}