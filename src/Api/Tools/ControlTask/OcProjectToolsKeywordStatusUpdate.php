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

namespace Api\Tools\ControlTask;

use Core\Profile\RpcRequest;

/**
 * Name 批量启停关键词调控任务.
 *
 * 巨量营销智擎版接口，参数通过 setParams() 原样透传。
 * Class OcProjectToolsKeywordStatusUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1872138027320329
 */
class OcProjectToolsKeywordStatusUpdate extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/tools_keyword/status/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
