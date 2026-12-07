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

namespace Api\Tools\MaterialBoost;

use Core\Profile\RpcRequest;

/**
 * Name 开启素材起量.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsMaterialRaiseCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1841780308383884
 */
class ToolsMaterialRaiseCreate extends RpcRequest
{
    protected string $url = '/v3.0/tools/material_raise/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
