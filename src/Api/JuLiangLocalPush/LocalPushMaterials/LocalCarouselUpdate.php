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

namespace Api\JuLiangLocalPush\LocalPushMaterials;

use Core\Profile\RpcRequest;

/**
 * Name 上传图文素材.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalCarouselUpdate.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1881480225749203
 */
class LocalCarouselUpdate extends RpcRequest
{
    protected string $url = '/v3.0/local/carousel/update/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';
}
