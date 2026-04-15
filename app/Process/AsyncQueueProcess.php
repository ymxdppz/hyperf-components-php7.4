<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: AsyncQueueProcess.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 下午5:59
 */

namespace App\Process;


use Hyperf\AsyncQueue\Process\ConsumerProcess;

class AsyncQueueProcess extends ConsumerProcess
{
    // 要注意和配置中的队列名称匹配
    protected $queue = 'redis-queue';
}