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
 * Name 查询钱包粒度操作记录.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletWalletOperationLogGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1848384507795715
 */
class SharedWalletWalletOperationLogGet extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/wallet_operation_log/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
