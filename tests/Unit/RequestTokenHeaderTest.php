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

use Core\Profile\RequestInterface;
use Core\Profile\TokenHeaderInterface;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\Response;
use OceanEngineSDK\OceanEngineClient;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class RequestTokenHeaderTest extends TestCase
{
    public function testTokenHeadersAreIsolatedBetweenRequests(): void
    {
        $handler = new MockHandler(array_fill(0, 4, new Response(200, [], '{"code":0}')));
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);

        $client->Account()->AccountRel->Oauth2AdvertiserGet()->send();
        self::assertSame('fixture-token', $handler->getLastRequest()->getHeaderLine('Access-Token'));
        self::assertFalse($handler->getLastRequest()->hasHeader('App-Access-Token'));

        $client->Tools()->QueryTool->ToolsInactiveAdvertiserList()->setParams(['app_id' => 1])->send();
        self::assertSame('fixture-token', $handler->getLastRequest()->getHeaderLine('App-Access-Token'));
        self::assertFalse($handler->getLastRequest()->hasHeader('Access-Token'));

        $client->Account()->AccountRel->Oauth2AppAccessToken()->setParams(['app_id' => 1, 'secret' => 'fixture-secret'])->send();
        self::assertSame('open.oceanengine.com', $handler->getLastRequest()->getUri()->getHost());
        self::assertFalse($handler->getLastRequest()->hasHeader('Access-Token'));
        self::assertFalse($handler->getLastRequest()->hasHeader('App-Access-Token'));

        $client->Account()->AccountRel->Oauth2AdvertiserGet()->send();
        self::assertSame('fixture-token', $handler->getLastRequest()->getHeaderLine('Access-Token'));
        self::assertFalse($handler->getLastRequest()->hasHeader('App-Access-Token'));
    }

    public function testExistingRequestInterfaceImplementationsKeepDefaultTokenHeader(): void
    {
        $request = $this->createMock(RequestInterface::class);
        $request->method('getUrl')->willReturn('/oauth2/advertiser/get/');
        $request->method('getMethod')->willReturn('GET');
        $request->method('getContentType')->willReturn('application/json');
        $request->method('getTimeout')->willReturn(60);
        $request->method('getParams')->willReturn(['page' => 1]);
        self::assertNotInstanceOf(TokenHeaderInterface::class, $request);

        $handler = new MockHandler([new Response(200, [], '{"code":0}')]);
        $client = new OceanEngineClient('fixture-token', httpHandler: $handler);
        $client->execute($request);

        self::assertSame('fixture-token', $handler->getLastRequest()->getHeaderLine('Access-Token'));
        self::assertFalse($handler->getLastRequest()->hasHeader('App-Access-Token'));
        self::assertSame('page=1', $handler->getLastRequest()->getUri()->getQuery());
    }
}
