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

namespace Api\JuLiangQianChuan\PCFullPromotion;

use Core\Profile\RpcRequest;

/**
 * Name 获取直播-乘方星选素材可投商品.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanOverallStarProductGet.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1872489111561108
 */
class QianchuanOverallStarProductGet extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/overall_star_product/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
