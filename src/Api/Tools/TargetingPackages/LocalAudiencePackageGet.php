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

namespace Api\Tools\TargetingPackages;

use Core\Profile\RpcRequest;

/**
 * Name 获取定向包.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalAudiencePackageGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1865802661094727
 */
class LocalAudiencePackageGet extends RpcRequest
{
    protected string $url = '/v3.0/local/audience_package/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
