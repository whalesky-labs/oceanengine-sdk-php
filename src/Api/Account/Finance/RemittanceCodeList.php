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

namespace Api\Account\Finance;

use Core\Profile\RpcRequest;

/**
 * Name 查询汇款码列表信息.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class RemittanceCodeList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1834443721254920
 */
class RemittanceCodeList extends RpcRequest
{
    protected string $url = '/v3.0/remittance_code/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
