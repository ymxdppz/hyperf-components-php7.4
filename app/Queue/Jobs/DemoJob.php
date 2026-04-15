<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: DemoJob.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 下午6:21
 */

namespace App\Queue\Jobs;


use App\Queue\AbstractJob;
use Exception;

class DemoJob extends AbstractJob
{
    private array $myParams;

    public function __construct($taskId, array $demoParams)
    {
        parent::__construct($taskId, []);
        $this->myParams = $demoParams;
    }

    /**
     * @throws Exception
     */
    public function handle()
    {
        if ($this->myParams['success'] === true) {
            var_dump("{$this->uniqueId}号任务完成");
        }

        // 这里注意,如果可能有异常发生,无论捕获与否,最终都要抛出异常,且最好自定义异常信息
        // 异常会触发消息重试
        throw new Exception($this->uniqueId . '号任务执行失败!', 500);
    }
}