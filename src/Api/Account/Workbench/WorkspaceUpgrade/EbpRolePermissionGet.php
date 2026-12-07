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
 * Name EBP用户角色接口权限查询.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpRolePermissionGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1872666215168064
 */
class EbpRolePermissionGet extends RpcRequest
{
    protected string $url = '/2/ebp/role_permission/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
