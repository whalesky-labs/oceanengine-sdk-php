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
 * Name 查询投放账户素材添加限制状态.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class ToolsExtremeMaterialLimitGet.
 *
 * @see https://open.oceanengine.com/labels/43/docs/1873286070954012
 */
class ToolsExtremeMaterialLimitGet extends RpcRequest
{
    protected string $url = '/v3.0/tools/extreme_material_limit/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
