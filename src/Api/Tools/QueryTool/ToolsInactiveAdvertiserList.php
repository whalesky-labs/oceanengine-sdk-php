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
 * Name 获取不活跃账户列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。客户端需传入应用级 Token。
 * Class ToolsInactiveAdvertiserList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1834548530596872
 */
class ToolsInactiveAdvertiserList extends RpcRequest
{
    protected string $url = '/v3.0/tools/inactive_advertiser/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';

    protected ?string $access_token_header = 'App-Access-Token';
}
