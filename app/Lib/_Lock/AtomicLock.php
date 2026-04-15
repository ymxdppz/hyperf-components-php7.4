<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: AtomicLock.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/11/4
 * Time: 上午10:55
 */

namespace App\Lib\_Lock;


use Swoole\Atomic;


class AtomicLock
{
    private static ?AtomicLock $_obj = null;

    private Atomic $atomic;

    private function __construct()
    {
        $this->atomic = new Atomic();
    }

    public static function getInstance(): AtomicLock
    {
        if (!self::$_obj instanceof self) {
            self::$_obj = new self();
        }
        return self::$_obj;
    }

    public function muxLock(): bool
    {
        while (true) {
            if ($this->atomic->cmpset(0, 1) !== false) {
                return true;
            }
            // 协程切换
            usleep(100);
        }
    }

    public function muxUnlock(): void
    {
        $this->atomic->set(0);
    }

    private function __clone()
    {
    }
}