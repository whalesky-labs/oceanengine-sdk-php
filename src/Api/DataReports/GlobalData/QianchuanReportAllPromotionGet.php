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

namespace Api\DataReports\GlobalData;

use Core\Profile\RpcRequest;

/**
 * Name 获取千川投放账户维度数据.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class QianchuanReportAllPromotionGet.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1865675229008199
 */
class QianchuanReportAllPromotionGet extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/report/all_promotion/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
