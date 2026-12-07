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
 * Name 全域计划升级为乘方计划.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanAdOverallMarketingUpdate.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1866761206705753
 */
class QianchuanAdOverallMarketingUpdate extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/ad/overall_marketing/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
