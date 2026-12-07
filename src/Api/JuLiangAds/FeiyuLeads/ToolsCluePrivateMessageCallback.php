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

namespace Api\JuLiangAds\FeiyuLeads;

use Core\Profile\RpcRequest;

/**
 * Name 私信线索转化回传接口.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsCluePrivateMessageCallback.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1826462960148556
 */
class ToolsCluePrivateMessageCallback extends RpcRequest
{
    protected string $url = '/2/tools/clue/private_message/callback/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
