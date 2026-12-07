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

namespace Api\JuLiangAds\AdsPro\ProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 批量更新深层项目出价.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ProjectDeepCpaBidUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1858175093068809
 */
class ProjectDeepCpaBidUpdate extends RpcRequest
{
    protected string $url = '/v3.0/project/deep_cpa_bid/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
