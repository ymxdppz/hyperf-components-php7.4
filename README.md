### 初始化的Hyperf框架

- 封装了一些标准化的中间件
    - 跨域中间件
    - 自定义全局中间件(404、405处理中间件)
    
    
- 定义了一些常见的异常，和对应的捕获器
    - 全局异常捕获
    - 全局HTTP异常处理
    - 验证器类型错误处理
    - 数据库未找到数据异常处理
    

- 配置了一些常用的配置选项
    - 日志等级及落盘文件分割配置

- 封装了一些常见业务需要的组件
    - AES加密、解密
    - 二维码、条形码、验证码
    - 基于共享内容方式的互斥锁
    - 日志客户端
    - Redis客户端
    - 自定义验证器
    - 常用函数
    
    
---

> 后续新的项目或者有类似组件的，可以直接参考(COPY)代码 Orz

## HTTP 请求组件 - RequestClient

> `App\Lib\_RequestClient\RequestClient`

> guzzle http 请求封装

使用示例

```php
use App\Lib\_RequestClient\RequestClient;

// 简单 GET 请求 结果使用 json_decode
RequestClient::instance()
    ->setQuery([
        'query' => '123'
    ])
    ->get("https://exmaple.com")
    ->json();

// 简单 POST 请求 结果不转换
RequestClient::instance()
    ->setJson([
        'json' => '123'
    ])
    ->post("https://exmaple.com")
    ->plain();

// 自定义 Options 并获取原始 ResponseInterface
RequestClient::instance()
    ->setOptions([
    
    ])
    ->method('PUT', 'https://example.com')
    ->response()
```

返回结果

```php
// 成功
$result = [
    'status' => true, // 请求是否成功
    'msg' => '', // 请求问题提示
    'data' => [], // 结果
];

// 失败
$result = [
    'status' => false, // 请求是否成功
    'msg' => '', // 请求问题提示
    'data' => [ // 结果 不一定有内容 请注意
        'code' => 404,
        'body' => 'Not Found.'
    ], 
];
```

---

> redis queue 使用示例

```php
<?php

declare(strict_types=1);

namespace App\Controller;

use App\Queue\DriverFactory;
use App\Queue\Jobs\DemoJob;

class IndexController extends AbstractController
{
    public function index()
    {
        for ($i = 0; $i < 20; $i++) {
            go(function () use ($i) {
                $driver = DriverFactory::getDriverInstance('redis-queue');
                $job = new DemoJob((string)$i, ['success' => true]);
                $driver->push($job);
            });
        }
        return [];
    }
}

```
