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
 * Name 查询代理商充值记录.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class AgentAdvRechargeRechargeRecord.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1836524802345028
 */
class AgentAdvRechargeRechargeRecord extends RpcRequest
{
    protected string $url = '/2/agent/adv/recharge/recharge_record/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
