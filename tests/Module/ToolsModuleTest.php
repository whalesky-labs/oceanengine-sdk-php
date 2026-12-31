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

use Api\Tools\ControlTask\OcProjectToolsMaterialRaiseUpdate;
use Api\Tools\DouYinInfluencerMgmt\ToolsAwemeInfoSearch;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use OceanEngineSDK\OceanEngineClient;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ToolsModuleTest extends TestCase
{
    public function testDouYinInfluencerRequestCanBeBuilt(): void
    {
        $client = new OceanEngineClient('token');

        $request = $client->Tools()
            ->DouYinInfluencerMgmt
            ->ToolsAwemeInfoSearch();

        self::assertInstanceOf(ToolsAwemeInfoSearch::class, $request);
        self::assertSame('/2/tools/aweme_info_search/', $request->getUrl());
        self::assertSame('GET', $request->getMethod());
    }

    public function testQianChuanControlTaskSendsTopLevelBidType(): void
    {
        $handler = new MockHandler([new Response(200, [], '{"code":0,"message":"OK"}')]);
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);
        $params = [
            'advertiser_id' => 123,
            'ad_id' => 456,
            'name' => '素材追投',
            'scene' => 'MATERIAL_ADD_BUDGET',
            'smart_bid_type' => 'SMART_BID_CONSERVATIVE',
            'material_ids' => [101, 102],
            'budget' => 50,
            'duration' => 1.5,
        ];
        $client->Tools()->GlobalPlanningTool->QianChuanAdControlTaskCreate()->setParams($params)->send();

        $sent = $handler->getLastRequest();
        self::assertNotNull($sent);
        self::assertSame('https://api.oceanengine.com/open_api/v1.0/qianchuan/uni_promotion/ad/control_task/create/', (string) $sent->getUri());
        self::assertSame('POST', $sent->getMethod());
        self::assertSame('application/json', $sent->getHeaderLine('Content-Type'));
        self::assertSame('fixture-token', $sent->getHeaderLine('Access-Token'));
        self::assertSame($params, json_decode((string) $sent->getBody(), true, 512, JSON_THROW_ON_ERROR));
    }

    public function testMaterialRaiseUpdateRequestCanBeBuilt(): void
    {
        $client = new OceanEngineClient('token');

        $request = $client->Tools()->ControlTask->OcProjectToolsMaterialRaiseUpdate();
        $byMethod = $client->Tools()->ControlTask()->OcProjectToolsMaterialRaiseUpdate();

        self::assertInstanceOf(OcProjectToolsMaterialRaiseUpdate::class, $request);
        self::assertInstanceOf(OcProjectToolsMaterialRaiseUpdate::class, $byMethod);
        self::assertSame('/v3.0/oc_project/tools_material_raise/update/', $request->getUrl());
        self::assertSame('POST', $request->getMethod());
        self::assertSame('application/json', $request->getContentType());
        $request->check();
        self::assertSame([], $request->getParams());
    }

    public function testMaterialRaiseUpdateSendsParametersUnchanged(): void
    {
        $handler = new MockHandler([
            new Response(200, [], '{"code":0,"message":"OK","data":{"schedule_id":456}}'),
        ]);
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);
        $params = [
            'advertiser_id' => 'not-validated-by-sdk',
            'schedule_id' => '456',
            'raise_info' => [
                'material_ids' => [1, 2],
                'raise_budget' => 1.25,
                'adjust_duration' => '0.5',
                'schedule_name' => '素材起量调控任务',
                'unknown_nested_field' => ['enabled' => true],
            ],
            'unknown_field' => ['value' => 'passthrough'],
        ];

        $request = $client->Tools()->ControlTask->OcProjectToolsMaterialRaiseUpdate()->setParams($params);
        $response = $request->send();

        self::assertSame($params, $request->getParams());
        $httpRequest = $handler->getLastRequest();
        self::assertNotNull($httpRequest);
        self::assertSame('https://api.oceanengine.com/open_api/v3.0/oc_project/tools_material_raise/update/', (string) $httpRequest->getUri());
        self::assertSame('POST', $httpRequest->getMethod());
        self::assertSame('application/json', $httpRequest->getHeaderLine('Content-Type'));
        self::assertSame('fixture-token', $httpRequest->getHeaderLine('Access-Token'));
        self::assertSame($params, json_decode((string) $httpRequest->getBody(), true, 512, JSON_THROW_ON_ERROR));
        self::assertSame(['code' => 0, 'message' => 'OK', 'data' => ['schedule_id' => 456]], $response->getJsonBody());
    }
}
