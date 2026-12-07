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
 * Name 资金共享-设置子钱包盯盘规则.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletWatchRuleSubmit.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1841044864825417
 */
class SharedWalletWatchRuleSubmit extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/watch_rule/submit/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
