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
 * Name 兴趣关键词查询.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalInterestKeyword.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848488533820416
 */
class LocalInterestKeyword extends RpcRequest
{
    protected string $url = '/v3.0/local/interest/keyword/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
