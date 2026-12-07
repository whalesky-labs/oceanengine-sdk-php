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

namespace Api\JuLiangLocalPush\LocalPushAds\ProjectManagement;

use Core\Profile\RpcRequest;

/**
 * Name 获取可用留资组件列表.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalToolPackListGet.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848481263218688
 */
class LocalToolPackListGet extends RpcRequest
{
    protected string $url = '/v3.0/local/tool_pack_list/get/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
