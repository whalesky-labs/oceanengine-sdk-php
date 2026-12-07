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

namespace Api\JuLiangAds\AdsSmart\OptimizationGoals;

use Core\Profile\RpcRequest;

/**
 * Name 标准项目下获取可用优化目标.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class EventManagerOptimizedGoalGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1865817103800970
 */
class EventManagerOptimizedGoalGet extends RpcRequest
{
    protected string $url = '/v3.0/event_manager/optimized_goal/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
