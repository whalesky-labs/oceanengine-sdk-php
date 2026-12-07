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

namespace Api\Materials\PlayableMgmt;

use Core\Profile\RpcRequest;

/**
 * Name 上传试玩/直玩素材.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。
 * Class FilePlayableCreate.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1836623015076167
 */
class FilePlayableCreate extends RpcRequest
{
    protected string $url = '/v3.0/file/playable/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
