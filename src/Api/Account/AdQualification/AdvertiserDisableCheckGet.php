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

namespace Api\Account\AdQualification;

use Core\Profile\RpcRequest;

/**
 * Name 投放账户注销前置校验接口.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class AdvertiserDisableCheckGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1879573613339780
 */
class AdvertiserDisableCheckGet extends RpcRequest
{
    protected string $url = '/2/advertiser/disable/check/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
