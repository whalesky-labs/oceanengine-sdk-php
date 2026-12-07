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

namespace Api\Tools\AppManagement;

use Core\Profile\RpcRequest;

/**
 * Name 查询游戏玩法列表.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class GameplayList.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1849726032553225
 */
class GameplayList extends RpcRequest
{
    protected string $url = '/v3.0/gameplay/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
