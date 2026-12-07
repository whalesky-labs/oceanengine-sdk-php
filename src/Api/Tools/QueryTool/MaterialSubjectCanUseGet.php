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

namespace Api\Tools\QueryTool;

use Core\Profile\RpcRequest;

/**
 * Name 查询素材是否可用.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class MaterialSubjectCanUseGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1880989004154892
 */
class MaterialSubjectCanUseGet extends RpcRequest
{
    protected string $url = '/v3.0/material/subject/canUse/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
