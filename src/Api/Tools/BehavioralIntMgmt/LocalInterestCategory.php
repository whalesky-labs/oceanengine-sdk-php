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

namespace Api\Tools\BehavioralIntMgmt;

use Core\Profile\RpcRequest;

/**
 * Name 兴趣类目查询.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalInterestCategory.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848488007184460
 */
class LocalInterestCategory extends RpcRequest
{
    protected string $url = '/v3.0/local/interest/category/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
