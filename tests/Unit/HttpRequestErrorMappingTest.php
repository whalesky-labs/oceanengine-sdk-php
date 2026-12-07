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
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;

/**
 * @internal
 * @coversNothing
 */
final class HttpRequestErrorMappingTest extends TestCase
{
    public function testRequestExceptionCanBeMappedWithHttpStatusAndResponseBody(): void
    {
        $request = new Request('GET', 'https://example.com/test');
        $response = new Response(
            429,
            ['Content-Type' => 'application/json'],
            '{"code":40100,"message":"rate limited"}'
        );
        $requestException = RequestException::create($request, $response);

        $mapped = $this->mapRequestException($requestException);

        self::assertSame(429, $mapped->getCode());
        self::assertSame(429, $mapped->getHttpStatus());
        self::assertSame('{"code":40100,"message":"rate limited"}', $mapped->getResponseBody());
        self::assertStringContainsString('HTTP 429', $mapped->getMessage());
        self::assertStringContainsString('rate limited', $mapped->getMessage());
    }

    public function testRequestExceptionWithoutResponseKeepsNullResponseMetadata(): void
    {
        $request = new Request('GET', 'https://example.com/test');
        $requestException = new RequestException('Connection failed', $request);

        $mapped = $this->mapRequestException($requestException);

        self::assertNull($mapped->getHttpStatus());
        self::assertNull($mapped->getResponseBody());
        self::assertSame(400, $mapped->getCode());
    }

    /**
     * @dataProvider networkExceptionProvider
     */
    public function testConnectionFailureIsMappedWithoutResponseMetadata(string $class): void
    {
        $request = new Request('GET', 'https://example.com/test');
        $mapped = $this->mapRequestException(new $class('Connection failed', $request));

        self::assertNull($mapped->getHttpStatus());
        self::assertNull($mapped->getResponseBody());
        self::assertSame(400, $mapped->getCode());
        self::assertStringContainsString('Connection failed', $mapped->getMessage());
    }

    public static function networkExceptionProvider(): array
    {
        $cases = ['connect' => [ConnectException::class]];
        foreach (['NetworkException', 'NetworkTimeoutException', 'ConnectTimeoutException'] as $name) {
            $class = 'GuzzleHttp\Exception\\' . $name;
            if (class_exists($class)) {
                $cases[$name] = [$class];
            }
        }

        return $cases;
    }

    public function testHttpErrorMiddlewareKeepsResponseAndDiagnosticLogging(): void
    {
        $body = '{"code":50000,"message":"fixture error"}';
        $logger = $this->createMock(LoggerInterface::class);
        $logger->expects(self::once())->method('debug')->with('OceanEngine HTTP response', [
            'http_status' => 503,
            'content_encoding' => null,
            'content_length' => strlen($body),
            'body_bytes' => strlen($body),
        ]);

        try {
            HttpRequest::curl('https://example.com/test', runtimeConfig: [
                'enable_retry' => false,
                'handler' => new MockHandler([new Response(503, ['Content-Length' => (string) strlen($body)], $body)]),
                'response_logger' => $logger,
            ]);
            self::fail('Expected an SDK exception for HTTP 503.');
        } catch (OceanEngineException $e) {
            self::assertSame(503, $e->getHttpStatus());
            self::assertSame(503, $e->getCode());
            self::assertSame($body, $e->getResponseBody());
        }
    }

    private function mapRequestException(TransferException $e): OceanEngineException
    {
        try {
            HttpRequest::curl((string) $e->getRequest()->getUri(), runtimeConfig: [
                'enable_retry' => false,
                'handler' => new MockHandler([$e]),
            ]);
            self::fail('Expected the SDK to map the Guzzle exception.');
        } catch (OceanEngineException $exception) {
            return $exception;
        }
    }
}
