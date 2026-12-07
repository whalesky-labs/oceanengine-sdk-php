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

namespace Api\JuLiangLocalPush\LocalPushAds\ProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 查询营销页详情.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalMarketPageGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848482831406092
 */
class LocalMarketPageGet extends RpcRequest
{
    protected string $url = '/v3.0/local/market_page/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
