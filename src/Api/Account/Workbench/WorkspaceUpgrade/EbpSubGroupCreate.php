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
 * Name 工作台组织管理——创建子组织.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpSubGroupCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1873739066289152
 */
class EbpSubGroupCreate extends RpcRequest
{
    protected string $url = '/v3.0/ebp/sub_group/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
