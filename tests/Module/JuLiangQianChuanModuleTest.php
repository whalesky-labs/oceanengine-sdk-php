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

namespace Tests\Module;

use Api\JuLiangQianChuan\AdvertisingMgmt\AccountBudget\AccountBudgetGet;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use OceanEngineSDK\OceanEngineClient;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class JuLiangQianChuanModuleTest extends TestCase
{
    public function testAccountBudgetRequestCanBeBuilt(): void
    {
        $client = new OceanEngineClient('token');

        $request = $client->JuLiangQianChuan()
            ->AccountBudget
            ->AccountBudgetGet();

        self::assertInstanceOf(AccountBudgetGet::class, $request);
        self::assertSame('/v1.0/qianchuan/account/budget/get/', $request->getUrl());
        self::assertSame('GET', $request->getMethod());
    }

    /**
     * @dataProvider overallPlanProvider
     */
    public function testOverallPlanSendsParametersUnchanged(string $method, array $params): void
    {
        $handler = new MockHandler([new Response(200, [], '{"code":0,"message":"OK"}')]);
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);
        $params = ['advertiser_id' => 123] + $params;
        $request = $client->JuLiangQianChuan()->PCFullPromotion->{$method}()->setParams($params);
        $request->send();

        $sent = $handler->getLastRequest();
        self::assertNotNull($sent);
        self::assertSame($params, json_decode((string) $sent->getBody(), true, 512, JSON_THROW_ON_ERROR));
        self::assertSame($params, $request->getParams());
    }

    public static function overallPlanProvider(): array
    {
        $creatives = [
            ['product_id' => 101, 'aweme_uid' => 456],
            ['product_id' => 102, 'aweme_uid' => 456],
        ];

        return [
            'live volume with estimates' => ['QianchuanOverallLiveCreate', [
                'aweme_id' => 456,
                'delivery_setting' => [
                    'smart_bid_type' => 'SMART_BID_CONSERVATIVE',
                    'budget' => 100,
                    'daily_delivery_time' => 2.5,
                    'min_estimate_convert' => 3,
                    'estimate_convert' => 5,
                    'estimate_roi_goal' => 1.75,
                    'min_estimate_roi_goal' => 1.25,
                ],
            ]],
            'live cost control' => ['QianchuanOverallLiveCreate', [
                'aweme_id' => 456,
                'delivery_setting' => ['smart_bid_type' => 'SMART_BID_CUSTOM', 'budget' => 300, 'roi2_goal' => 2.5],
            ]],
            'live duration update' => ['QianchuanOverallLiveUpdate', [
                'ad_id' => 789,
                'delivery_setting' => ['budget' => 30, 'daily_delivery_time' => 0.5],
            ]],
            'product volume with one creator' => ['QianchuanOverallVideoCreate', [
                'name' => '商品放量',
                'product_ids' => [101, 102],
                'delivery_setting' => ['smart_bid_type' => 'SMART_BID_CONSERVATIVE', 'budget' => 50.25],
                'multi_product_creative_list' => $creatives,
            ]],
            'product budget update' => ['QianchuanOverallVideoUpdate', [
                'ad_id' => 790,
                'delivery_setting' => ['budget' => 30],
                'multi_product_creative_list' => $creatives,
            ]],
            'upgrade with per-plan ROI' => ['QianchuanAdOverallMarketingUpdate', [
                'ad_id_list' => [['ad_id' => 791, 'roi2_goal' => 1.5], ['ad_id' => 792, 'roi2_goal' => 2.75]],
            ]],
        ];
    }
}
