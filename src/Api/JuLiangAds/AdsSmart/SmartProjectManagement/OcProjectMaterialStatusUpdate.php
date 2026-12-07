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
 * Name 批量修改投放项目下素材状态.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectMaterialStatusUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854930119140363
 */
class OcProjectMaterialStatusUpdate extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/material/status/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
