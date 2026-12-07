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
 * Name 更新定向包.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalAudiencePackageUpdate.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1865803054737420
 */
class LocalAudiencePackageUpdate extends RpcRequest
{
    protected string $url = '/v3.0/local/audience_package/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
