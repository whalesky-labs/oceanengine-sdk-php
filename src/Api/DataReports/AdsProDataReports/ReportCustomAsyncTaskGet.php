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

namespace Api\DataReports\AdsProDataReports;

use Core\Profile\RpcRequest;

/**
 * Name 自定义报表—获取异步任务列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ReportCustomAsyncTaskGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1769189735826436
 */
class ReportCustomAsyncTaskGet extends RpcRequest
{
    protected string $url = '/v3.0/report/custom/async_task/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
