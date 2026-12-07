<?php

declare(strict_types=1);
/**
 * This file is part of Marketing PHP SDK.
 *
 * @link     https://github.com/westng/oceanengine-sdk-php
 * @document https://github.com/westng/oceanengine-sdk-php
 * @contact  westng
 * @license  https://github.com/westng/oceanengine-sdk-php/blob/main/LICENSE
 */

namespace Core\Http;

use GuzzleHttp\Handler\CurlFactory;
use GuzzleHttp\Handler\CurlFactoryInterface;
use GuzzleHttp\Handler\EasyHandle;
use Psr\Http\Message\RequestInterface;

/**
 * legacy cURL Hook 句柄在请求结束后直接关闭，避免原生 cURL 回调清理与句柄复用。
 */
final class LegacyCurlFactory implements CurlFactoryInterface
{
    private CurlFactory $factory;

    public function __construct()
    {
        $this->factory = new CurlFactory(0);
    }

    public function create(RequestInterface $request, array $options): EasyHandle
    {
        return $this->factory->create($request, $options);
    }

    public function release(EasyHandle $easy): void
    {
        $handle = $easy->handle;
        unset($easy->handle);
        curl_close($handle);
    }
}
