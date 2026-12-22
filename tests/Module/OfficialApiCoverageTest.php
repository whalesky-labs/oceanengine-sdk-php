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

use Core\Profile\RpcRequest;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use OceanEngineSDK\OceanEngineClient;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class OfficialApiCoverageTest extends TestCase
{
    /**
     * @dataProvider contractProvider
     */
    public function testModuleCallsMatchOfficialContract(array $contract): void
    {
        $client = new OceanEngineClient('fixture-token');
        $request = $this->buildRequest($client, $contract['class']);
        $byMethod = $this->buildRequest($client, $contract['class'], true);

        self::assertInstanceOf($contract['class'], $request);
        self::assertInstanceOf($contract['class'], $byMethod);
        self::assertSame($contract['url_metadata'], $request->getUrl());
        self::assertSame($contract['method'], $request->getMethod());
        self::assertSame($contract['content_type'], $request->getContentType());
        self::assertSame($contract['auth_header'], $request->getAccessTokenHeader());

        if (! $contract['existing']) {
            $request->check();
            self::assertSame([], $request->getParams());
            $params = ['advertiser_id' => 'caller-value', 'future_field' => ['values' => [1, '2', null, false]]];
            self::assertSame($request, $request->setParams($params));
            $request->check();
            self::assertSame($params, $request->getParams());
        }
    }

    public static function contractProvider(): array
    {
        $fixtures = [
            __DIR__ . '/../Fixtures/api-contracts-2026-12-07.json',
            __DIR__ . '/../Fixtures/api-contracts-2026-12-22.json',
        ];
        $cases = [];
        foreach ($fixtures as $fixture) {
            $contracts = json_decode(file_get_contents($fixture), true, 512, JSON_THROW_ON_ERROR);
            foreach ($contracts as $contract) {
                $cases[$contract['class']] = [$contract];
            }
        }

        return $cases;
    }

    /**
     * @dataProvider jsonContractProvider
     */
    public function testOutgoingRequestsPreserveCallerParameters(array $contract): void
    {
        $body = '{"code":0,"message":"OK","data":{"future_response_field":{"accepted":true}}}';
        $handler = new MockHandler([new Response(200, [], $body)]);
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);
        $params = [
            'advertiser_id' => 123,
            'app_id' => 456,
            'secret' => 'fixture-secret',
            'schedule_id' => '789',
            'budget_mode' => 'SPECIFIED',
            'budget' => 1234.56,
            'cursor' => 0,
            'filtering' => ['ids' => ['1', '2'], 'name' => '素材 & + /'],
            'raise_info' => ['material_ids' => [1, 2], 'raise_budget' => 1.25, 'adjust_duration' => '0.5'],
            'future_field' => ['value' => 'unchanged'],
        ];
        $request = $this->buildRequest($client, $contract['class'])->setParams($params);
        $response = $request->send();

        $sent = $handler->getLastRequest();
        self::assertNotNull($sent);
        self::assertSame($contract['method'], $sent->getMethod());
        self::assertSame($contract['request_url'], (string) $sent->getUri()->withQuery(''));
        self::assertSame($contract['content_type'], $sent->getHeaderLine('Content-Type'));
        foreach (['Access-Token', 'App-Access-Token'] as $header) {
            self::assertSame($contract['auth_header'] === $header ? 'fixture-token' : '', $sent->getHeaderLine($header));
        }

        if ($contract['method'] === 'GET') {
            self::assertSame(http_build_query($params), $sent->getUri()->getQuery());
            self::assertSame('', (string) $sent->getBody());
        } else {
            self::assertSame('', $sent->getUri()->getQuery());
            self::assertSame($params, json_decode((string) $sent->getBody(), true, 512, JSON_THROW_ON_ERROR));
        }

        self::assertSame($params, $request->getParams());
        self::assertSame($body, $response->getBody());
        self::assertSame(json_decode($body, true, 512, JSON_THROW_ON_ERROR), $response->getJsonBody());
    }

    public static function jsonContractProvider(): array
    {
        return array_filter(self::contractProvider(), static fn (array $case): bool => $case[0]['content_type'] === 'application/json');
    }

    private function buildRequest(OceanEngineClient $client, string $class, bool $methods = false): RpcRequest
    {
        $parts = explode('\\', $class);
        array_shift($parts);
        $name = array_pop($parts);
        $module = array_shift($parts);
        $proxy = $client->{$module}();
        foreach ($parts as $part) {
            $proxy = $methods ? $proxy->{$part}() : $proxy->{$part};
        }

        return $proxy->{$name}();
    }
}
