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

namespace Api\JuLiangStarMap\MassiveStarMap\WorkspaceUpgrade;

use Core\Profile\RpcRequest;

/**
 * Name 获取升级版巨量引擎工作台账户星广联投任务已投稿达人信息.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class ToolsEbpStarTaskTaskAuthorGet.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1868950079138956
 */
class ToolsEbpStarTaskTaskAuthorGet extends RpcRequest
{
    protected string $url = '/v3.0/tools/ebp/star_task/task_author/get/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
