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
 * Name 获取账户可投品牌列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class DpaBrandAdvAuthFuzzyGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1866516136873355
 */
class DpaBrandAdvAuthFuzzyGet extends RpcRequest
{
    protected string $url = '/v3.0/dpa/brand/adv_auth/fuzzy/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
