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
 * Name 获取全店托管计划下商品列表.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanUniPromotionPromshopProductGet.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1870062108453964
 */
class QianchuanUniPromotionPromshopProductGet extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/uni_promotion/promshop/product/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
