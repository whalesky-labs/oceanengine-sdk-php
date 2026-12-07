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

namespace Api\Tools\QueryTool;

use Core\Profile\RpcRequest;

/**
 * Name 查询非积分处置数据.
 *
 * 巨量千川接口，参数通过 setParams() 原样透传。
 * Class SecurityNonScoreDisposalInfoGet.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1861973600988617
 */
class SecurityNonScoreDisposalInfoGet extends RpcRequest
{
    protected string $url = '/v3.0/security/non_score_disposal_info/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
