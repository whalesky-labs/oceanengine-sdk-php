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

namespace Api\JuLiangAds\AdsSmart\SmartProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 获取全域创编可用抖音号.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class UniProjectAwemeAuthorizedGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854930373174281
 */
class UniProjectAwemeAuthorizedGet extends RpcRequest
{
    protected string $url = '/v3.0/uni_project/aweme/authorized/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
