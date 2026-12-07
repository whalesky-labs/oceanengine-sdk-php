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
 * Name 编辑全域投放项目.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class UniProjectUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1854910852321354
 */
class UniProjectUpdate extends RpcRequest
{
    protected string $url = '/v3.0/uni_project/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
