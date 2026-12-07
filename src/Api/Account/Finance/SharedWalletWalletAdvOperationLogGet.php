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
 * Name 资金共享-查询ADV粒度操作记录.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletWalletAdvOperationLogGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1848384541742468
 */
class SharedWalletWalletAdvOperationLogGet extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/wallet_adv_operation_log/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
