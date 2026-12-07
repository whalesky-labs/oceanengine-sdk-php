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

namespace Api\Account\Workbench\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取工作台组织关系（升级版）.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpLevelGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1829551362400384
 */
class EbpLevelGet extends RpcRequest
{
    protected string $url = '/2/ebp/level/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
