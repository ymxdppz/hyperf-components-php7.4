<?php

declare(strict_types=1);

/**
 * Created by PhpStorm
 * Name: CoreMiddleware.php
 * User: JerryTian<tzfforyou@163.com>
 * Date: 2021/6/30
 * Time: 下午2:01
 */

namespace App\Middleware;

use App\Constants\SysErrorCode;
use Hyperf\HttpMessage\Stream\SwooleStream;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Class CoreMiddleware
 * @package App\Middleware
 * 自定义全局中间件
 */
class CoreMiddleware extends \Hyperf\HttpServer\CoreMiddleware
{
    /**
     * 404自定义
     * @param ServerRequestInterface $request
     * @return ResponseInterface
     */
    protected function handleNotFound(ServerRequestInterface $request): ResponseInterface
    {
        return $this->response()->withHeader('Content-Type', 'application/json')
            ->withStatus(404)->withBody(new SwooleStream(json_encode([
                'code'   => SysErrorCode::ROUTE_NOT_FOUND,
                'msg'    => SysErrorCode::getMessage(SysErrorCode::ROUTE_NOT_FOUND),
                'status' => false,
                'data'   => []
            ], JSON_UNESCAPED_UNICODE)));
    }

    /**
     * 405自定义
     * @param array $methods
     * @param ServerRequestInterface $request
     * @return ResponseInterface
     */
    protected function handleMethodNotAllowed(array $methods, ServerRequestInterface $request): ResponseInterface
    {
        return $this->response()->withHeader('Content-Type', 'application/json')
            ->withStatus(405)->withBody(new SwooleStream(json_encode([
                'code'   => SysErrorCode::HTTP_METHOD_ERR,
                'msg'    => SysErrorCode::getMessage(SysErrorCode::HTTP_METHOD_ERR),
                'status' => false,
                'data'   => []
            ], JSON_UNESCAPED_UNICODE)));
    }
}