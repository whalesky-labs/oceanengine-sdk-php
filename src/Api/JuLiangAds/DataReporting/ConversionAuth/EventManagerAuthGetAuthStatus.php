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

namespace Api\JuLiangAds\DataReporting\ConversionAuth;

use Core\Profile\RpcRequest;

/**
 * Name 查询鉴权开启状态.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EventManagerAuthGetAuthStatus.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1727544879404043
 */
class EventManagerAuthGetAuthStatus extends RpcRequest
{
    protected string $url = 'https://ad.oceanengine.com/open_api/2/event_manager/auth/get_auth_status';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
