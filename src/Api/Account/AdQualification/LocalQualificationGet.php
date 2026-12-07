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

namespace Api\Account\AdQualification;

use Core\Profile\RpcRequest;

/**
 * Name 获取主体资质.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalQualificationGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1849311987038410
 */
class LocalQualificationGet extends RpcRequest
{
    protected string $url = '/v3.0/local/qualification/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
