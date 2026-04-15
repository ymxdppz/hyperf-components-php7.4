<?php

declare(strict_types=1);


namespace App\Lib\_Image;

use App\Lib\_Redis\Redis;
use Gregwar\Captcha\CaptchaBuilder;
use Gregwar\Captcha\PhraseBuilder;

/**
 * Class Captcha
 * @package App\Lib\_Image
 * 依赖<Redis>&<gregwar/captcha>包
 */
class Captcha
{
    private \Hyperf\Redis\Redis $redis;

    private string $prefix = 'captcha_';

    public function __construct()
    {
        $this->redis = Redis::getRedisInstance();
    }

    public function getStream(string $unique): string
    {
        // 验证码长度和范围
        $phrase = new PhraseBuilder(4, 'abcdefghijklmnpqrstuvwxyz123456789');
        // 初始化验证码
        $builder = new CaptchaBuilder(null, $phrase);
        // 创建验证码
        $builder->build();
        // 获取验证码内容
        $phrase = $builder->getPhrase();
        // 验证码写入redis
        $this->redis->del($this->prefix . $unique);
        $this->redis->setex($this->prefix . $unique, 300, $phrase);

        return $builder->get();
    }

    public function verify(string $captcha, string $unique): bool
    {
        if ($this->getPhrase($unique) == $captcha) {
            $this->redis->del($this->prefix . $unique);
            return true;
        }
        return false;
    }

    private function getPhrase(string $unique): string
    {
        return $this->redis->get($this->prefix . $unique) ?: '';
    }
}