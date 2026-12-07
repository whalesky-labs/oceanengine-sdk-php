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
 * Name 获取标准投放项目列表（新版）.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalOcProjectList.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1872561465118212
 */
class LocalOcProjectList extends RpcRequest
{
    protected string $url = '/v3.0/local/oc_project/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
