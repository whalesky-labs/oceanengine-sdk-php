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
 * Name 行为关键词查询.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalActionKeyword.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848487896231948
 */
class LocalActionKeyword extends RpcRequest
{
    protected string $url = '/v3.0/local/action/keyword/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
