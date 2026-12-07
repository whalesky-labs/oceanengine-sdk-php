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

namespace Api\Materials\PlayableMgmt\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取账户可用的组织试玩/直玩素材.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpPlayableList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1870677509430347
 */
class ToolsEbpPlayableList extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/playable/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
