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

namespace Api\Tools\AppManagement;

use Core\Profile\RpcRequest;

/**
 * Name 查询鸿蒙应用列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsAppManagementHarmonyAppList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1826461039581386
 */
class ToolsAppManagementHarmonyAppList extends RpcRequest
{
    protected string $url = '/2/tools/app_management/harmony_app_list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
