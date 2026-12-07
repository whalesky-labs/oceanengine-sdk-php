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

namespace Api\Account\Workbench\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取组织认证及授权主体列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpSubjectList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1855089467521035
 */
class ToolsEbpSubjectList extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/subject/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
