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

namespace Core\Profile;

interface TokenHeaderInterface
{
    /**
     * 获取承载客户端 Token 的请求头名称，null 表示无需 Token.
     */
    public function getAccessTokenHeader(): ?string;
}
