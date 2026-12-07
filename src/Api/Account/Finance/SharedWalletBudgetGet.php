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
 * Name 资金共享-查询子钱包预算.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletBudgetGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1840959608957207
 */
class SharedWalletBudgetGet extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/budget/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
