<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: AbstractJob.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 下午6:01
 */

namespace App\Queue;


use Hyperf\AsyncQueue\Job;

/**
 * 建议所有的消息体都继承该抽象类
 * Class AbstractJob
 * @package App\Job
 */
abstract class AbstractJob extends Job
{
    /**
     * 最大尝试次数(max = $maxAttempts+1)
     * @var int
     */
    public $maxAttempts = 2;

    /**
     * 任务编号(传递编号相同任务会被覆盖!)
     * @var string
     */
    public string $uniqueId;

    /**
     * 消息参数
     * @var array
     */
    public array $params = [];

    public function __construct($taskId, $params)
    {
        list($this->uniqueId, $this->params) = [$taskId, $params];
    }

    public function handle()
    {
        // TODO: Implement handle() method.
    }
}