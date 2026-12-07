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

namespace Api\Tools\QueryTool;

use Core\Profile\RpcRequest;

/**
 * Name 获取操作日志详情.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsLogSearchDetailGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854930515444873
 */
class ToolsLogSearchDetailGet extends RpcRequest
{
    protected string $url = '/2/tools/log_search/detail/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
