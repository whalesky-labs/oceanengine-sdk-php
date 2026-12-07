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

namespace Api\Tools\ControlTask;

use Core\Profile\RpcRequest;

/**
 * Name 编辑素材起量调控任务.
 *
 * 巨量营销智擎版接口，支持编辑素材列表、起量预算、调控时长和任务名称。
 * 仅支持 adjust_material_switch=ON 且 adjust_mode=EXPLORE_VOLUME 的调控中或未生效任务，不支持短剧项目。
 * 请求参数通过 setParams() 原样透传，业务规则由平台校验。
 * Class OcProjectToolsMaterialRaiseUpdate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1883614245400586
 */
class OcProjectToolsMaterialRaiseUpdate extends RpcRequest
{
    protected string $url = '/v3.0/oc_project/tools_material_raise/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
