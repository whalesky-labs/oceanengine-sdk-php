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
 * Name 批量更新项目出价.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ProjectCpaBidUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1858174581876745
 */
class ProjectCpaBidUpdate extends RpcRequest
{
    protected string $url = '/v3.0/project/cpa_bid/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
