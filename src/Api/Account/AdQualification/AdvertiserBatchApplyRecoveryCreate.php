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

namespace Api\Account\AdQualification;

use Core\Profile\RpcRequest;

/**
 * Name 提交闲置账户恢复申请.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class AdvertiserBatchApplyRecoveryCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1884884490834392
 */
class AdvertiserBatchApplyRecoveryCreate extends RpcRequest
{
    protected string $url = '/2/advertiser/batch_apply_recovery/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
