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
 * Name 乘方商品-抖音号选择列表.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanOverallAwemeList.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1870942264507403
 */
class QianchuanOverallAwemeList extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/overall_aweme/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
