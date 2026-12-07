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
 * Name 批量获取广告审核建议.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalPromotionRejectReasonGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848484376642649
 */
class LocalPromotionRejectReasonGet extends RpcRequest
{
    protected string $url = '/v3.0/local/promotion/reject_reason/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
