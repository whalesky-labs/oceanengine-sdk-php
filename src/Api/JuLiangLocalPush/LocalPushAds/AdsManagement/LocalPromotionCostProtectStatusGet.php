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

namespace Api\JuLiangLocalPush\LocalPushAds\AdsManagement;

use Core\Profile\RpcRequest;

/**
 * Name 获取单元成本保障状态.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalPromotionCostProtectStatusGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1866308600274000
 */
class LocalPromotionCostProtectStatusGet extends RpcRequest
{
    protected string $url = '/v3.0/local/promotion/cost_protect_status/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
