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

namespace Api\JuLiangAds\ProductManagement\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取账户可用品牌行业信息.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class DpaBrandAdvAuthIndustryGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1866517384079625
 */
class DpaBrandAdvAuthIndustryGet extends RpcRequest
{
    protected string $url = '/v3.0/dpa/brand/adv_auth/industry/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
