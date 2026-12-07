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
 * Name 工作台组织管理——查看账户绑定组织.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpAdvBindGroupGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1873740163136728
 */
class EbpAdvBindGroupGet extends RpcRequest
{
    protected string $url = '/v3.0/ebp/adv_bind_group/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
