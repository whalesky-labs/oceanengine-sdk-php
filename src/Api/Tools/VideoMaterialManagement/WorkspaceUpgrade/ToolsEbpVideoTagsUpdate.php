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

namespace Api\Tools\VideoMaterialManagement\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 升级版工作台更新视频标签.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpVideoTagsUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1881652854313100
 */
class ToolsEbpVideoTagsUpdate extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/video/tags/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
