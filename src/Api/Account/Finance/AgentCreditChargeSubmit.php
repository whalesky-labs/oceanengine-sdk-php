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
 * Name 代理商提交授信充值.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class AgentCreditChargeSubmit.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1832711098846217
 */
class AgentCreditChargeSubmit extends RpcRequest
{
    protected string $url = '/2/agent/credit_charge/submit/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
