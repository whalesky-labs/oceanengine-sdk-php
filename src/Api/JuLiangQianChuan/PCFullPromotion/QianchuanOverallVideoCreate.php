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
 * Name 新建乘方商品投放计划.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanOverallVideoCreate.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1872485038037385
 */
class QianchuanOverallVideoCreate extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/overall_video/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
