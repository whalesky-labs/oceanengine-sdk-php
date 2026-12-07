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

namespace Api\JuLiangAds\AdsSmart\SmartProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 获取投放项目审核建议.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectRejectReasonGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854930234989579
 */
class OcProjectRejectReasonGet extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/reject_reason/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
