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
 * Name 获取项目诊断-重复投放建议.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsProjectDiagnosisSuggestionList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1872851830768907
 */
class ToolsProjectDiagnosisSuggestionList extends RpcRequest
{
    protected string $url = '/v3.0/tools/project_diagnosis/suggestion/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
