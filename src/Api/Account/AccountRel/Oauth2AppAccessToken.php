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

namespace Api\Account\AccountRel;

use Core\Profile\RpcRequest;

/**
 * Name 获取APP Access Token.
 *
 * 巨量营销接口，参数通过 setParams() 原样透传。无需 Access-Token，使用 app_id 和 secret 获取应用级 Token。
 * Class Oauth2AppAccessToken.
 *
 * @see https://open.oceanengine.com/labels/7/docs/1713655428885516
 */
class Oauth2AppAccessToken extends RpcRequest
{
    protected string $url = 'https://open.oceanengine.com/open_api/oauth2/app_access_token/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';

    protected ?string $access_token_header = null;
}
