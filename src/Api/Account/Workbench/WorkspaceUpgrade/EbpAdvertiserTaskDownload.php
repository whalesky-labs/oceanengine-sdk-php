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
 * Name 下载获取升级版巨量引擎工作台账户任务结果.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class EbpAdvertiserTaskDownload.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1829552986209882
 */
class EbpAdvertiserTaskDownload extends RpcRequest
{
    protected string $url = '/2/ebp/advertiser/task/download/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
