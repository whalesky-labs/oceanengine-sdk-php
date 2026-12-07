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
 * Name 资金共享-创建小钱包.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletSubWalletCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1859153660820492
 */
class SharedWalletSubWalletCreate extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/sub_wallet/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
