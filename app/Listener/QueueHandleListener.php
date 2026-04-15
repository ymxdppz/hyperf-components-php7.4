<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: QueueHandleListener.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 下午6:10
 */

namespace App\Listener;


use App\Lib\_Log\Log;
use Hyperf\AsyncQueue\Event\FailedHandle;
use Hyperf\AsyncQueue\Event\QueueLength;
use Hyperf\AsyncQueue\Event\RetryHandle;
use Hyperf\Contract\StdoutLoggerInterface;
use Hyperf\Event\Contract\ListenerInterface;

class QueueHandleListener implements ListenerInterface
{
    /**
     * 控制台日志
     * @var StdoutLoggerInterface
     */
    protected StdoutLoggerInterface $logger;

    protected array $level = [
        'debug'   => 10,
        'info'    => 50,
        'warning' => 500,
    ];

    public function __construct(StdoutLoggerInterface $logger)
    {
        $this->logger = $logger;
    }

    public function listen(): array
    {
        return [
            // 队列长度信息事件
            QueueLength::class,
            // 消费失败事件
            FailedHandle::class,
            // 重试消息事件
            RetryHandle::class
        ];
    }


    public function process(object $event)
    {
        if ($event instanceof QueueLength) {
            list($value, $message) = [0, sprintf('Queue length of %s is %d.', $event->key, $event->length)];
            foreach ($this->level as $level => $value) {
                if ($event->length < $value) {
                    Log::get('[QueueHandleListener][process]')->{$level}($message);
                    $this->logger->{$level}($message);
                    break;
                }
            }

            if ($event->length >= $value) {
                Log::get('[QueueHandleListener][process]')->error($message);
                $this->logger->error($message);
            }
        } elseif ($event instanceof FailedHandle) {
            list($msg, $trace) = [
                '消息最终消费失败,原因为:' . $event->getThrowable()->getMessage(),
                $event->getThrowable()->getTrace(),
            ];
            Log::get('[QueueHandleListener][process]')->error($msg, $trace);
            $this->logger->error($msg);
        } elseif ($event instanceof RetryHandle) {
            list($msg, $trace) = [
                '消息正在重试,原因为:' . $event->getThrowable()->getMessage(),
                $event->getThrowable()->getTrace(),
            ];
            Log::get('[QueueHandleListener][process]')->warning($msg, $trace);
            $this->logger->error($msg);
        }
    }
}