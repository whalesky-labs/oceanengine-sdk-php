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

namespace Api\Tools\AppManagement\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 查询IOS应用列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class IosAppList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1866322298595340
 */
class IosAppList extends RpcRequest
{
    protected string $url = '/v3.0/ios_app/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
