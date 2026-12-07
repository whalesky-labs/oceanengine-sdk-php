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
 * Name 工作台组织管理——解绑账户.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpGroupBindAccountDelete.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1873738023776650
 */
class EbpGroupBindAccountDelete extends RpcRequest
{
    protected string $url = '/v3.0/ebp/group_bind_account/delete/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
