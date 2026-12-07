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

namespace Api\JuLiangLocalPush\LocalPushAds\ProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 获取标准投放项目详情.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalOcProjectGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1872563621154816
 */
class LocalOcProjectGet extends RpcRequest
{
    protected string $url = '/v3.0/local/oc_project/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
