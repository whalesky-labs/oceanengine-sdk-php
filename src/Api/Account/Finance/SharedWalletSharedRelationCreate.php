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
 * Name 资金共享-共享钱包绑定/换绑/解绑.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class SharedWalletSharedRelationCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1848121521443095
 */
class SharedWalletSharedRelationCreate extends RpcRequest
{
    protected string $url = '/v3.0/shared_wallet/shared_relation/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
