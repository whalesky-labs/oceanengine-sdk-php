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

namespace Api\JuLiangStarMap\MassiveStarMap;

use Core\Profile\RpcRequest;

/**
 * Name 查询助推组标签定向的选项值.
 *
 * 巨量星图接口，参数通过 setParams() 原样透传。
 * Class StarVasGetBoostGroupOptions.
 *
 * @see https://open.oceanengine.com/labels/13/docs/1851090583270855
 */
class StarVasGetBoostGroupOptions extends RpcRequest
{
    protected string $url = '/2/star/vas/get_boost_group_options/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
