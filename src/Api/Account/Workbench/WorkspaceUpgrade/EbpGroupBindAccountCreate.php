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
 * Name 工作台组织管理——绑定账户.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpGroupBindAccountCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1873739341685916
 */
class EbpGroupBindAccountCreate extends RpcRequest
{
    protected string $url = '/v3.0/ebp/group_bind_account/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
