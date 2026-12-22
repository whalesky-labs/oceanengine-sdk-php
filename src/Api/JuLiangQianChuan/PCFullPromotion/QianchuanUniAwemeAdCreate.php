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

namespace Api\JuLiangQianChuan\PCFullPromotion;

use Core\Profile\RpcRequest;

/**
 * Name 新建全域推广计划
 * Class QianchuanUniAwemeAdCreate.
 *
 * @deprecated 平台将于 2027-01-04 下线该接口，请按投放类型使用 PCFullPromotion 下的 QianchuanOverallLiveCreate 或 QianchuanOverallVideoCreate
 */
class QianchuanUniAwemeAdCreate extends RpcRequest
{
    protected string $url = '/v1.0/qianchuan/uni_aweme/ad/create/';

    protected string $method = 'POST';

    protected string $content_type = 'application/json';

    /**
     * 千川广告主id.
     */
    protected int $advertiser_id;
}
