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

namespace Api\Materials\ImageVideoMgmt;

use Core\Profile\RpcRequest;

/**
 * Name 获取账户可用的组织视频列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class FileEbpVideoGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1847847898159115
 */
class FileEbpVideoGet extends RpcRequest
{
    protected string $url = '/v3.0/file/ebp_video/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
