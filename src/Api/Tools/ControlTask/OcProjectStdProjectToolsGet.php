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
 * Name 获取项目下剩余可建调控任务数量.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectStdProjectToolsGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1872130175108228
 */
class OcProjectStdProjectToolsGet extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/std_project/tools/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
