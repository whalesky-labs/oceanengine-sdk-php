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

namespace Api\JuLiangQianChuan\AdvertisingMgmt\AccountBudget;

use Core\Profile\RpcRequest;

/**
 * Name 更新账户日预算
 * Class AccountBudgetUpdate.
 *
 * @see https://open.oceanengine.com/labels/12/docs/1777637543919619
 */
class AccountBudgetUpdate extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/account/budget/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';

    /**
     * 操作的广告主id.
     */
    protected int $advertiser_id;
}
