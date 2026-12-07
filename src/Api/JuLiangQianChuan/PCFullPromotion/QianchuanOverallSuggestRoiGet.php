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
 * Name 获取乘方投放控成本计划建议支付ROI目标.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanOverallSuggestRoiGet.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1871505298758800
 */
class QianchuanOverallSuggestRoiGet extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/overall/suggest/roi/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
