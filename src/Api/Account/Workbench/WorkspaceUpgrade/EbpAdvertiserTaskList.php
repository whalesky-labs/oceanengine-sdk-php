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
 * Name 查询获取升级版巨量引擎工作台账户任务状态.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpAdvertiserTaskList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1829552777525449
 */
class EbpAdvertiserTaskList extends RpcRequest
{
    protected string $url = '/2/ebp/advertiser/task/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
