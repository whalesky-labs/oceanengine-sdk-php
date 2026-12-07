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

namespace Api\Tools\AdsDiagnosisPro;

use Core\Profile\RpcRequest;

/**
 * Name 获取诊断建议.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsDiagnosisSuggestionGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1847119758118924
 */
class ToolsDiagnosisSuggestionGet extends RpcRequest
{
    protected string $url = '/v3.0/tools/diagnosis/suggestion/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
