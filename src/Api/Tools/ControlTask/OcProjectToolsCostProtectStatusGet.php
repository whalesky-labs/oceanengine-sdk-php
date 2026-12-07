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

namespace Api\Tools\ControlTask;

use Core\Profile\RpcRequest;

/**
 * Name 获取任务成本保障状态.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectToolsCostProtectStatusGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1872133236794380
 */
class OcProjectToolsCostProtectStatusGet extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/tools/cost_protect_status/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
