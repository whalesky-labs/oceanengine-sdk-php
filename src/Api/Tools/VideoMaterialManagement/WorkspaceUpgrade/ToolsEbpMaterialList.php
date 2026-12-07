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

namespace Api\Tools\VideoMaterialManagement\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取组织维度视频列表（ebp）.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpMaterialList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1871578054932524
 */
class ToolsEbpMaterialList extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/material/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
