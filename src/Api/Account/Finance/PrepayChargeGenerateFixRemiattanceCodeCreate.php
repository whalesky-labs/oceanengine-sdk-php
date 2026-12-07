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
 * Name 投放账户对公充值.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class PrepayChargeGenerateFixRemiattanceCodeCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1860068027672588
 */
class PrepayChargeGenerateFixRemiattanceCodeCreate extends RpcRequest
{
    protected string $url = '/v3.0/prepay_charge/generate_fix_remiattance_code/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
