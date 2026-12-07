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

namespace Tests\Unit;

use Core\Exception\OceanEngineException;
use Core\Http\HttpRequest;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class HttpRequestRetryTest extends TestCase
{
    /**
     * @dataProvider retryableResultProvider
     */
    public function testTransientFailuresAreRetried(object $failure): void
    {
        $handler = new MockHandler([$failure, new Response(200, [], '{"code":0,"data":"retried"}')]);
        $response = HttpRequest::curl('https://example.com/retry', runtimeConfig: [
            'handler' => $handler,
            'enable_retry' => true,
            'max_retries' => 1,
            'retry_delay' => 0,
        ]);

        self::assertSame(['code' => 0, 'data' => 'retried'], $response->getJsonBody());
        self::assertCount(0, $handler);
    }

    public static function retryableResultProvider(): array
    {
        $request = new Request('GET', 'https://example.com/retry');
        $cases = [
            'HTTP 429' => [new Response(429, [], '{"code":40100}')],
            'HTTP 503' => [new Response(503)],
            'business throttle' => [new Response(200, [], '{"code":40100}')],
            'business server error' => [new Response(200, [], '{"code":50001}')],
            'connection failure' => [new ConnectException('Connection failed', $request)],
            'server exception' => [RequestException::create($request, new Response(503))],
        ];
        foreach (['NetworkException', 'NetworkTimeoutException', 'ConnectTimeoutException'] as $name) {
            $class = 'GuzzleHttp\Exception\\' . $name;
            if (class_exists($class)) {
                $cases[$name] = [new $class('Network failed', $request)];
            }
        }

        return $cases;
    }

    public function testExhaustedRetriesProduceSdkException(): void
    {
        $request = new Request('GET', 'https://example.com/retry');
        $handler = new MockHandler([
            new ConnectException('First failure', $request),
            new ConnectException('Final failure', $request),
            new Response(200),
        ]);

        try {
            HttpRequest::curl((string) $request->getUri(), runtimeConfig: [
                'handler' => $handler,
                'enable_retry' => true,
                'max_retries' => 1,
                'retry_delay' => 0,
            ]);
            self::fail('Expected an exception after exhausting retries.');
        } catch (OceanEngineException $e) {
            self::assertCount(1, $handler);
            self::assertNull($e->getHttpStatus());
            self::assertNull($e->getResponseBody());
            self::assertStringContainsString('Final failure', $e->getMessage());
        }
    }

    /**
     * @dataProvider nonRetryableResultProvider
     */
    public function testDisabledAndNonRetryableResponsesAreNotReplayed(bool $retryEnabled, int $status, string $body): void
    {
        $handler = new MockHandler([new Response($status, [], $body), new Response(200)]);
        try {
            $response = HttpRequest::curl('https://example.com/retry', runtimeConfig: [
                'handler' => $handler,
                'enable_retry' => $retryEnabled,
                'max_retries' => 2,
                'retry_delay' => 0,
            ]);
            self::assertSame(200, $status);
            self::assertSame($body, $response->getBody());
        } catch (OceanEngineException $e) {
            self::assertSame($status, $e->getHttpStatus());
            self::assertSame($body, $e->getResponseBody());
        }
        self::assertCount(1, $handler);
    }

    public static function nonRetryableResultProvider(): array
    {
        return [
            'disabled' => [false, 503, '{"code":50000}'],
            'client error' => [true, 400, '{"code":40001}'],
            'business error' => [true, 200, '{"code":40001}'],
        ];
    }
}
