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
 * Name 升级版工作台组织上传试玩/直玩素材.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpPlayableUpload.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1870677384747337
 */
class ToolsEbpPlayableUpload extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/playable/upload/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
