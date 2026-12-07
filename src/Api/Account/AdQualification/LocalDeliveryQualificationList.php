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

namespace Api\Account\AdQualification;

use Core\Profile\RpcRequest;

/**
 * Name 获取投放资质.
 *
 * 巨量本地推接口，参数通过 setParams() 原样透传。
 * Class LocalDeliveryQualificationList.
 *
 * @see https://open.oceanengine.com/labels/37/docs/1848479321495563
 */
class LocalDeliveryQualificationList extends RpcRequest
{
    protected string $url = '/v3.0/local/delivery_qualification/list/';

    protected string $method = 'GET';

    protected string $content_type = 'application/json';
}
