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

namespace Api\Materials\ImageVideoMgmt;

use Core\Profile\RpcRequest;

/**
 * Name 获取素材诊断-重复投放风险.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class MaterialDuplicateRiskGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1882253520784460
 */
class MaterialDuplicateRiskGet extends RpcRequest
{
    protected string $url = '/v3.0/material/duplicate_risk/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
