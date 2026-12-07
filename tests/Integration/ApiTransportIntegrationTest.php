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

namespace Tests\Integration;

use OceanEngineSDK\OceanEngineClient;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
final class ApiTransportIntegrationTest extends TestCase
{
    public function testImageUploadAndRawDownloadWithLocalServer(): void
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        self::assertIsResource($socket);
        $address = stream_socket_get_name($socket, false);
        fclose($socket);
        self::assertIsString($address);

        $server = proc_open(
            [PHP_BINARY, '-n', '-S', $address, __DIR__ . '/../Fixtures/api-transport-router.php'],
            [2 => ['pipe', 'w']],
            $pipes
        );
        self::assertIsResource($server);
        $imagePath = null;

        try {
            stream_set_timeout($pipes[2], 5);
            self::assertStringContainsString('Development Server', (string) fgets($pipes[2]));
            $client = new OceanEngineClient('fixture-token', serverUrl: 'http://' . $address . '/open_api');
            $client->setRetryEnabled(false);
            $imagePath = tempnam(sys_get_temp_dir(), 'oe-image-');
            self::assertIsString($imagePath);
            $bytes = "\x89PNG\r\n\x1a\nfixture\x00\xff";
            file_put_contents($imagePath, $bytes);

            $request = $client->JuLiangLocalPush()->LocalPushMaterials->LocalImageUpload()->setParams([
                'local_account_id' => 123,
                'image_file' => new \CURLFile($imagePath, 'image/png', 'fixture.png'),
                'future_field' => 'unchanged',
            ]);
            self::assertFalse($request->shouldEnableRetry());
            $payload = $request->send()->getJsonBody();

            self::assertSame('POST', $payload['method']);
            self::assertSame('/open_api/v3.0/local/image/upload/', $payload['path']);
            self::assertStringStartsWith('multipart/form-data; boundary=', $payload['content_type']);
            self::assertSame('fixture-token', $payload['token']);
            self::assertSame(['local_account_id' => '123', 'future_field' => 'unchanged'], $payload['fields']);
            self::assertSame(['name' => 'fixture.png', 'type' => 'image/png', 'sha256' => hash('sha256', $bytes)], $payload['file']);

            $download = $client->Account()->Workbench->WorkspaceUpgrade->EbpAdvertiserTaskDownload()
                ->setParams(['enterprise_organization_id' => 123, 'task_id' => 456])->send();
            self::assertSame(200, $download->getStatus());
            self::assertSame("fixture-download\x00\xff", $download->getBody());
        } finally {
            if (is_string($imagePath)) {
                unlink($imagePath);
            }
            proc_terminate($server);
            fclose($pipes[2]);
            proc_close($server);
        }
    }
}
