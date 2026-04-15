<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: BootAppListener.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/3
 * Time: 上午9:50
 */

namespace App\Listener;


use App\Lib\_Lock\AtomicLock;
use Hyperf\Event\Contract\ListenerInterface;
use Hyperf\Framework\Event\BootApplication;

/**
 * 启动APP时,开启AtomicLock锁
 * Class BootAppListener
 * @package App\Listener
 */
class BootAppListener implements ListenerInterface
{

    public function listen(): array
    {
        return [
            BootApplication::class
        ];
    }

    public function process(object $event)
    {
        AtomicLock::getInstance();
    }
}