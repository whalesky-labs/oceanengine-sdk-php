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

namespace Api\Account\Workbench;

use Core\Profile\RpcRequest;

/**
 * Name 获取旧版巨量引擎工作台下账户列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class MajordomoAdvertiserSelect.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1696710519607296
 */
class MajordomoAdvertiserSelect extends RpcRequest
{
    protected string $url = '/2/majordomo/advertiser/select/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
