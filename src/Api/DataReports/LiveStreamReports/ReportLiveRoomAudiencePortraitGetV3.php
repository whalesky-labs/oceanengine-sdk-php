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

namespace Api\DataReports\LiveStreamReports;

use Core\Profile\RpcRequest;

/**
 * Name 直播间受众分析报表【新】.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ReportLiveRoomAudiencePortraitGetV3.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1844124823356825
 */
class ReportLiveRoomAudiencePortraitGetV3 extends RpcRequest
{
    protected string $url = '/v3.0/report/report/live_room/audience/portrait/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
