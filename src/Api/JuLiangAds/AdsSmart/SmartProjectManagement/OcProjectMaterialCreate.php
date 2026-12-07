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
 * Name 批量添加投放项目下素材.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectMaterialCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854929666566346
 */
class OcProjectMaterialCreate extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/material/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
