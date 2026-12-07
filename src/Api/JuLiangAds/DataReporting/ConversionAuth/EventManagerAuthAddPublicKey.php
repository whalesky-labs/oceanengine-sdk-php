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
 * Name 新增公钥.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EventManagerAuthAddPublicKey.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1727544879404043
 */
class EventManagerAuthAddPublicKey extends RpcRequest
{
    protected string $url = 'https://ad.oceanengine.com/open_api/2/event_manager/auth/add_public_key';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
