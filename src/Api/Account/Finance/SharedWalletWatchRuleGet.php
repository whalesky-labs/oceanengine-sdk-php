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
 * Name 资金共享-查询子钱包盯盘规则.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletWatchRuleGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1840960035997696
 */
class SharedWalletWatchRuleGet extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/watch_rule/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
