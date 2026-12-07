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
 * Name 代理商预付充值生成汇款码.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class AgentPrepayChargeGenerateRemittanceCode.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1834443692643336
 */
class AgentPrepayChargeGenerateRemittanceCode extends RpcRequest
{
    protected string $url = '/2/agent/prepay_charge/generate_remittance_code/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
