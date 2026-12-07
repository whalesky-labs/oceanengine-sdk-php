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

namespace Core\Http;

use Core\Exception\InvalidParamException;
use Core\Exception\OceanEngineException;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\ServerException;
use GuzzleHttp\Exception\TransferException;
use GuzzleHttp\Handler\CurlHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Client\NetworkExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Log\LoggerInterface;
use Swoole\Coroutine;
use Swoole\Runtime;

class HttpRequest
{
    private const RUNTIME_MODE_AUTO = 'auto';

    private const RUNTIME_MODE_FPM = 'fpm';

    private const RUNTIME_MODE_CLI = 'cli';

    private const RUNTIME_MODE_SWOOLE = 'swoole';

    private const CLIENT_POOL_MAX_SIZE = 32;

    public static int $connectTimeout = 20;

    public static int $readTimeout = 30;

    // Default retry settings (used when runtime config is not passed).
    public static bool $enableRetry = true;

    public static int $maxRetries = 3;

    public static int $retryDelay = 1000;

    public static array $retryableStatusCodes = [408, 429, 500, 502, 503, 504];

    public static array $retryableBusinessCodes = [40100, 40110, 50000];

    /**
     * 是否校验证书，或指定 CA 证书文件路径。
     */
    public static bool|string $verify = true;

    /**
     * @var array<string, Client>
     */
    private static array $clientPool = [];

    /**
     * Runtime mode override.
     */
    private static string $runtimeMode = self::RUNTIME_MODE_AUTO;

    /**
     * 发送 HTTP 请求.
     *
     * @param string $url 请求地址
     * @param string $method HTTP 方法
     * @param null|array<string, mixed>|string $postFields 请求体
     * @param array<string, string> $headers 请求头
     * @param array<string, mixed> $runtimeConfig
     */
    public static function curl(
        string $url,
        string $method = 'GET',
        null|array|string $postFields = null,
        array $headers = [],
        array $runtimeConfig = []
    ): HttpResponse {
        $config = self::normalizeRuntimeConfig($runtimeConfig);
        $method = strtoupper($method);

        if (self::usesLegacyCurlHook() && ! array_key_exists('accept-encoding', array_change_key_case($headers))) {
            $headers['Accept-Encoding'] = 'identity';
        }

        if (self::shouldUseUploadRequestPath($method, $postFields)) {
            return self::sendUploadRequest($url, $method, $postFields, $headers, $config);
        }

        $runtimeMode = self::resolveRuntimeMode($config);
        $client = self::getClient($config, $runtimeMode);
        $options = self::buildStandardRequestOptions($method, $postFields, $headers, $config);
        $logger = $config['response_logger'];

        try {
            $response = $client->request($method, $url, $options);
        } catch (TransferException $e) {
            // Guzzle 8 仅在 ResponseException 上提供 getResponse()。
            $response = method_exists($e, 'getResponse') ? $e->getResponse() : null;
            $statusCode = $response?->getStatusCode();
            $responseBody = $response !== null ? (string) $response->getBody() : null;
            if ($logger !== null && $response !== null) {
                self::logStandardResponse($logger, $response, strlen($responseBody));
            }
            $message = 'HTTP Request Error: ' . $e->getMessage();

            if ($statusCode !== null) {
                $message .= ' (HTTP ' . $statusCode . ')';
            }

            if ($responseBody !== null && $responseBody !== '') {
                $message .= ' Response: ' . $responseBody;
            }

            $exception = new OceanEngineException(
                $message,
                $statusCode ?? ($e->getCode() ?: 400)
            );
            $exception->setHttpStatus($statusCode);
            $exception->setResponseBody($responseBody);

            throw $exception;
        }

        $body = (string) $response->getBody();
        if ($logger !== null) {
            self::logStandardResponse($logger, $response, strlen($body));
        }

        $httpResponse = new HttpResponse();
        $httpResponse->setBody($body);
        $httpResponse->setStatus($response->getStatusCode());

        return $httpResponse;
    }

    /**
     * 构建 JSON 返回体（可用于测试或 API 输出）.
     *
     * @param null|array<string, mixed> $data 数据体
     * @param string $msg 提示消息
     * @param int $code 状态码
     */
    public static function renderJSON(?array $data = [], string $msg = 'ok', int $code = 200): string
    {
        return json_encode([
            'code' => $code,
            'msg' => $msg,
            'data' => $data,
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * 设置默认重试配置（仅作用于未传 runtimeConfig 的请求）.
     *
     * @param int $maxRetries 最大重试次数
     * @param int $retryDelay 重试基础间隔（毫秒）
     * @param array<int, int> $retryableStatusCodes 可重试 HTTP 状态码
     * @param bool $enableRetry 是否启用重试
     * @param array<int, int> $retryableBusinessCodes 可重试业务状态码
     */
    public static function setRetryConfig(
        int $maxRetries,
        int $retryDelay,
        array $retryableStatusCodes = [],
        bool $enableRetry = true,
        array $retryableBusinessCodes = []
    ): void {
        self::$enableRetry = $enableRetry;
        self::$maxRetries = $maxRetries;
        self::$retryDelay = $retryDelay;
        if ($retryableStatusCodes !== []) {
            self::$retryableStatusCodes = $retryableStatusCodes;
        }
        if ($retryableBusinessCodes !== []) {
            self::$retryableBusinessCodes = $retryableBusinessCodes;
        }

        self::$clientPool = [];
    }

    /**
     * 启用或禁用默认重试机制.
     *
     * @param bool $enabled 是否启用重试
     */
    public static function setRetryEnabled(bool $enabled): void
    {
        self::$enableRetry = $enabled;
        self::$clientPool = [];
    }

    /**
     * 设置 TLS 证书校验策略。
     *
     * @param bool $enabled 是否启用证书校验
     * @param null|string $caPath CA 证书文件路径（仅在 enabled=true 时生效）
     */
    public static function setVerify(bool $enabled, ?string $caPath = null): void
    {
        self::$verify = self::buildVerifyValue($enabled, $caPath);
        self::$clientPool = [];
    }

    /**
     * 设置运行环境模式。
     *
     * 支持 auto/fpm/cli/swoole，默认 auto（自动识别）。
     *
     * @param string $mode 运行模式
     */
    public static function setRuntimeMode(string $mode): void
    {
        $normalizedMode = self::normalizeRuntimeMode($mode);
        if ($normalizedMode === null) {
            throw new \InvalidArgumentException('Unsupported runtime mode. Allowed values: auto, fpm, cli, swoole.');
        }

        self::$runtimeMode = $normalizedMode;
        self::$clientPool = [];
    }

    /**
     * 获取当前生效的运行模式。
     */
    public static function getRuntimeMode(): string
    {
        return self::resolveRuntimeMode();
    }

    /**
     * 发送上传请求。
     *
     * @param null|array<string, mixed>|string $postFields
     * @param array<string, string> $headers
     * @param array<string, mixed> $config
     */
    private static function sendUploadRequest(
        string $url,
        string $method,
        null|array|string $postFields,
        array $headers,
        array $config
    ): HttpResponse {
        if (! is_array($postFields)) {
            throw new InvalidParamException('Upload request post fields must be an array.', 400);
        }

        $curlHandle = curl_init();
        if ($curlHandle === false) {
            throw new OceanEngineException('HTTP Request Error: failed to initialize cURL upload handle.', 500);
        }

        $curlOptions = self::buildUploadCurlOptions($url, $method, $postFields, $headers, $config);
        $logger = $config['response_logger'];
        $responseHeaders = [];

        if ($logger !== null) {
            $curlOptions[CURLOPT_HEADERFUNCTION] = static function ($handle, string $line) use (&$responseHeaders): int {
                if (str_starts_with($line, 'HTTP/')) {
                    $responseHeaders = [];
                } else {
                    [$name, $value] = array_pad(explode(':', $line, 2), 2, '');
                    $name = strtolower($name);
                    if ($name === 'content-encoding' || $name === 'content-length') {
                        $responseHeaders[$name] = trim($value);
                    }
                }

                return strlen($line);
            };
        }

        curl_setopt_array($curlHandle, $curlOptions);

        try {
            $rawResponse = curl_exec($curlHandle);
            if ($rawResponse === false) {
                $errorCode = curl_errno($curlHandle);
                $errorMessage = curl_error($curlHandle);

                throw new OceanEngineException(
                    'HTTP Request Error: cURL error ' . $errorCode . ': ' . $errorMessage . ' for ' . $url,
                    400
                );
            }

            $statusCode = (int) curl_getinfo($curlHandle, CURLINFO_HTTP_CODE);
            $responseBody = (string) $rawResponse;
            if ($logger !== null) {
                self::logResponse(
                    $logger,
                    $statusCode,
                    strlen($responseBody),
                    $responseHeaders['content-encoding'] ?? '',
                    $responseHeaders['content-length'] ?? ''
                );
            }

            $httpResponse = new HttpResponse();
            $httpResponse->setBody($responseBody);
            $httpResponse->setStatus($statusCode);

            return $httpResponse;
        } finally {
            curl_close($curlHandle);
        }
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function getClient(array $config, string $runtimeMode): Client
    {
        if (isset($config['handler']) || ! self::shouldUseClientPool($config, $runtimeMode)) {
            return self::createClient($config);
        }

        $cacheKey = self::buildClientCacheKey($config, $runtimeMode);

        if (! isset(self::$clientPool[$cacheKey])) {
            if (count(self::$clientPool) >= self::CLIENT_POOL_MAX_SIZE) {
                array_shift(self::$clientPool);
            }

            self::$clientPool[$cacheKey] = self::createClient($config);
        }

        return self::$clientPool[$cacheKey];
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function createClient(array $config): Client
    {
        $handler = $config['handler'] ?? null;
        if ($handler === null && self::usesLegacyCurlHook()) {
            // 不保留 legacy Hook 句柄，避免 Guzzle 8 清理其不支持的 cURL 回调选项。
            $handler = new CurlHandler(['handle_factory' => new LegacyCurlFactory()]);
        }
        $stack = HandlerStack::create($handler);

        if ($config['enable_retry']) {
            $stack->push(self::createRetryMiddleware($config));
        }

        return new Client([
            'handler' => $stack,
            'verify' => $config['verify'],
        ]);
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function buildClientCacheKey(array $config, string $runtimeMode): string
    {
        return md5((string) json_encode([
            'runtime_mode' => $runtimeMode,
            'enable_retry' => $config['enable_retry'],
            'max_retries' => $config['max_retries'],
            'retry_delay' => $config['retry_delay'],
            'retryable_status_codes' => $config['retryable_status_codes'],
            'retryable_business_codes' => $config['retryable_business_codes'],
            'verify' => $config['verify'],
        ], JSON_UNESCAPED_SLASHES));
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function shouldUseClientPool(array $config, string $runtimeMode): bool
    {
        if (array_key_exists('reuse_client', $config)) {
            return (bool) $config['reuse_client'];
        }

        // 协程常驻环境下默认禁用全局复用，避免跨协程共享状态。
        if ($runtimeMode === self::RUNTIME_MODE_SWOOLE) {
            return false;
        }

        return true;
    }

    /**
     * @param array<string, mixed> $config
     */
    private static function createRetryMiddleware(array $config): callable
    {
        return Middleware::retry(
            function (
                $retries,
                RequestInterface $request,
                ?ResponseInterface $response = null,
                ?\Exception $exception = null
            ) use ($config): bool {
                if ($retries >= $config['max_retries']) {
                    return false;
                }

                if ($exception instanceof NetworkExceptionInterface) {
                    return true;
                }

                if ($exception instanceof ServerException) {
                    return true;
                }

                if ($response && in_array($response->getStatusCode(), $config['retryable_status_codes'], true)) {
                    return true;
                }

                if ($response && $response->getStatusCode() === 200) {
                    try {
                        $body = (string) $response->getBody();
                        $data = json_decode($body, true);

                        if (is_array($data) && isset($data['code']) && is_numeric($data['code'])) {
                            $businessCode = (int) $data['code'];

                            if ($businessCode === 0) {
                                return false;
                            }

                            if (in_array($businessCode, $config['retryable_business_codes'], true)) {
                                return true;
                            }

                            if ($businessCode >= 50000 && $businessCode < 60000) {
                                return true;
                            }
                        }
                    } catch (\Exception $e) {
                        return false;
                    }
                }

                return false;
            },
            function ($retries) use ($config): int {
                return (int) ($config['retry_delay'] * pow(2, max(0, $retries - 1)));
            }
        );
    }

    private static function logStandardResponse(LoggerInterface $logger, ResponseInterface $response, int $bodyLength): void
    {
        self::logResponse(
            $logger,
            $response->getStatusCode(),
            $bodyLength,
            $response->getHeaderLine('X-Encoded-Content-Encoding') ?: $response->getHeaderLine('Content-Encoding'),
            $response->getHeaderLine('X-Encoded-Content-Length') ?: $response->getHeaderLine('Content-Length')
        );
    }

    private static function logResponse(
        LoggerInterface $logger,
        int $statusCode,
        int $bodyLength,
        string $encoding,
        string $encodedLength
    ): void {
        $encoding = strtolower(trim($encoding));
        if ($encoding !== '' && ! in_array($encoding, ['identity', 'gzip', 'x-gzip', 'deflate', 'br', 'zstd'], true)) {
            $encoding = 'other';
        }
        $contentLength = filter_var($encodedLength, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);

        $logger->debug('OceanEngine HTTP response', [
            'http_status' => $statusCode,
            'content_encoding' => $encoding === '' ? null : $encoding,
            'content_length' => $contentLength === false ? null : $contentLength,
            'body_bytes' => $bodyLength,
        ]);
    }

    /**
     * @param null|array<string, mixed>|string $postFields
     * @param array<string, string> $headers
     * @param array<string, mixed> $config
     * @return array<string, mixed>
     */
    private static function buildStandardRequestOptions(
        string $method,
        null|array|string $postFields,
        array $headers,
        array $config
    ): array {
        $options = [
            'headers' => $headers,
            'timeout' => $config['read_timeout'],
            'connect_timeout' => $config['connect_timeout'],
        ];

        if (! in_array($method, ['POST', 'PUT', 'PATCH'], true) || $postFields === null) {
            return $options;
        }

        if (is_array($postFields)) {
            $options['form_params'] = $postFields;
            return $options;
        }

        $options['body'] = $postFields;

        return $options;
    }

    /**
     * @param array<string, mixed> $postFields
     * @param array<string, string> $headers
     * @param array<string, mixed> $config
     * @return array<int, mixed>
     */
    private static function buildUploadCurlOptions(
        string $url,
        string $method,
        array $postFields,
        array $headers,
        array $config
    ): array {
        $normalizedHeaders = self::withoutHeader($headers, 'Content-Type');

        $options = [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HEADER => false,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_HTTPHEADER => self::formatCurlHeaders($normalizedHeaders),
            CURLOPT_ENCODING => array_change_key_case($normalizedHeaders)['accept-encoding'] ?? '',
            CURLOPT_CONNECTTIMEOUT => $config['connect_timeout'],
            CURLOPT_TIMEOUT => $config['read_timeout'],
            CURLOPT_POSTFIELDS => self::buildUploadCurlFields($postFields),
            CURLOPT_CUSTOMREQUEST => $method,
        ];

        if ($config['verify'] === false) {
            $options[CURLOPT_SSL_VERIFYPEER] = false;
            $options[CURLOPT_SSL_VERIFYHOST] = 0;
        } else {
            $options[CURLOPT_SSL_VERIFYPEER] = true;
            $options[CURLOPT_SSL_VERIFYHOST] = 2;

            if (is_string($config['verify'])) {
                $options[CURLOPT_CAINFO] = $config['verify'];
            }
        }

        return $options;
    }

    /**
     * @param array<string, mixed> $runtimeConfig
     * @return array<string, mixed>
     */
    private static function normalizeRuntimeConfig(array $runtimeConfig): array
    {
        $readTimeout = self::$readTimeout;
        if (array_key_exists('read_timeout', $runtimeConfig)) {
            $readTimeout = max(1, (int) $runtimeConfig['read_timeout']);
        }

        $connectTimeout = self::$connectTimeout;
        if (array_key_exists('connect_timeout', $runtimeConfig)) {
            $connectTimeout = max(1, (int) $runtimeConfig['connect_timeout']);
        }

        $enableRetry = self::$enableRetry;
        if (array_key_exists('enable_retry', $runtimeConfig)) {
            $enableRetry = (bool) $runtimeConfig['enable_retry'];
        }

        $maxRetries = self::$maxRetries;
        if (array_key_exists('max_retries', $runtimeConfig)) {
            $maxRetries = max(0, (int) $runtimeConfig['max_retries']);
        }

        $retryDelay = self::$retryDelay;
        if (array_key_exists('retry_delay', $runtimeConfig)) {
            $retryDelay = max(0, (int) $runtimeConfig['retry_delay']);
        }

        $runtimeMode = self::normalizeRuntimeMode($runtimeConfig['runtime_mode'] ?? null);

        $result = [
            'read_timeout' => $readTimeout,
            'connect_timeout' => $connectTimeout,
            'enable_retry' => $enableRetry,
            'max_retries' => $maxRetries,
            'retry_delay' => $retryDelay,
            'verify' => self::normalizeVerifyValue($runtimeConfig['verify'] ?? null, self::$verify),
            'handler' => is_callable($runtimeConfig['handler'] ?? null) ? $runtimeConfig['handler'] : null,
            'response_logger' => ($runtimeConfig['response_logger'] ?? null) instanceof LoggerInterface ? $runtimeConfig['response_logger'] : null,
            'retryable_status_codes' => self::normalizeIntArray(
                $runtimeConfig['retryable_status_codes'] ?? null,
                self::$retryableStatusCodes
            ),
            'retryable_business_codes' => self::normalizeIntArray(
                $runtimeConfig['retryable_business_codes'] ?? null,
                self::$retryableBusinessCodes
            ),
        ];

        if ($runtimeMode !== null) {
            $result['runtime_mode'] = $runtimeMode;
        }

        if (array_key_exists('reuse_client', $runtimeConfig)) {
            $result['reuse_client'] = (bool) $runtimeConfig['reuse_client'];
        }

        return $result;
    }

    /**
     * @param mixed $value
     * @param array<int, int> $default
     * @return array<int, int>
     */
    private static function normalizeIntArray($value, array $default): array
    {
        if (! is_array($value)) {
            return $default;
        }

        $normalized = [];
        foreach ($value as $item) {
            if (is_int($item) || (is_string($item) && is_numeric($item))) {
                $normalized[] = (int) $item;
            }
        }

        return $normalized === [] ? $default : array_values(array_unique($normalized));
    }

    private static function normalizeVerifyValue(mixed $value, bool|string $default): bool|string
    {
        if (is_bool($value)) {
            return $value;
        }

        if (is_string($value)) {
            $trimmed = trim($value);
            return $trimmed === '' ? $default : $trimmed;
        }

        return $default;
    }

    private static function buildVerifyValue(bool $enabled, ?string $caPath = null): bool|string
    {
        if (! $enabled) {
            return false;
        }

        if (is_string($caPath)) {
            $trimmed = trim($caPath);
            if ($trimmed !== '') {
                return $trimmed;
            }
        }

        return true;
    }

    /**
     * 从请求头中移除指定字段名（大小写不敏感）。
     *
     * @param array<string, string> $headers
     * @return array<string, string>
     */
    private static function withoutHeader(array $headers, string $headerName): array
    {
        foreach ($headers as $name => $_value) {
            if (strcasecmp($name, $headerName) === 0) {
                unset($headers[$name]);
            }
        }

        return $headers;
    }

    /**
     * @param null|array<string, mixed> $runtimeConfig
     */
    private static function resolveRuntimeMode(?array $runtimeConfig = null): string
    {
        if ($runtimeConfig !== null && isset($runtimeConfig['runtime_mode'])) {
            return (string) $runtimeConfig['runtime_mode'];
        }

        if (self::$runtimeMode !== self::RUNTIME_MODE_AUTO) {
            return self::$runtimeMode;
        }

        $envRuntimeMode = self::normalizeRuntimeMode(getenv('OCEANENGINE_RUNTIME_MODE') ?: null);
        if ($envRuntimeMode !== null && $envRuntimeMode !== self::RUNTIME_MODE_AUTO) {
            return $envRuntimeMode;
        }

        if (self::isSwooleRuntime()) {
            return self::RUNTIME_MODE_SWOOLE;
        }

        if (self::isFpmRuntime()) {
            return self::RUNTIME_MODE_FPM;
        }

        return self::RUNTIME_MODE_CLI;
    }

    private static function normalizeRuntimeMode(mixed $mode): ?string
    {
        if (! is_string($mode)) {
            return null;
        }

        $normalized = strtolower(trim($mode));
        $allowed = [
            self::RUNTIME_MODE_AUTO,
            self::RUNTIME_MODE_FPM,
            self::RUNTIME_MODE_CLI,
            self::RUNTIME_MODE_SWOOLE,
        ];

        if (! in_array($normalized, $allowed, true)) {
            return null;
        }

        return $normalized;
    }

    private static function isFpmRuntime(): bool
    {
        return PHP_SAPI === 'fpm-fcgi' || PHP_SAPI === 'cgi-fcgi';
    }

    private static function usesLegacyCurlHook(): bool
    {
        return self::isSwooleRuntime()
            && defined('SWOOLE_HOOK_CURL')
            && (Runtime::getHookFlags() & SWOOLE_HOOK_CURL) !== 0;
    }

    private static function isSwooleRuntime(): bool
    {
        if (! class_exists(Coroutine::class)) {
            return false;
        }

        try {
            return Coroutine::getCid() > -1;
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private static function buildUploadCurlFields(array $data): array
    {
        $fields = [];

        foreach ($data as $key => $value) {
            if ($value instanceof \CURLFile) {
                $filename = $value->getFilename();
                if ($filename === '') {
                    throw new InvalidParamException(
                        'client-check-error:Invalid Arguments: the file of "' . $key . '" must provide a filename.',
                        41
                    );
                }

                if (! file_exists($filename)) {
                    throw new InvalidParamException(
                        'client-check-error:Invalid Arguments: the file of "' . $key . '" does not exist: ' . $filename,
                        41
                    );
                }

                $fields[$key] = $value;
                continue;
            }

            if (is_string($value) && str_starts_with($value, '@')) {
                $path = substr($value, 1);
                if ($path === '') {
                    throw new InvalidParamException(
                        'client-check-error:Invalid Arguments: the file of "' . $key . '" can not be empty.',
                        41
                    );
                }

                if (! file_exists($path)) {
                    throw new InvalidParamException(
                        'client-check-error:Invalid Arguments: the file of "' . $key . '" does not exist: ' . $path,
                        41
                    );
                }

                if (! is_readable($path)) {
                    throw new InvalidParamException(
                        'client-check-error:Invalid Arguments: the file of "' . $key . '" is not readable: ' . $path,
                        41
                    );
                }

                $mimeType = mime_content_type($path);
                $fields[$key] = new \CURLFile(
                    $path,
                    is_string($mimeType) && $mimeType !== '' ? $mimeType : 'application/octet-stream',
                    basename($path)
                );
                continue;
            }

            $fields[$key] = is_bool($value) ? ($value ? '1' : '0') : $value;
        }

        return $fields;
    }

    /**
     * @param array<string, string> $headers
     * @return array<int, string>
     */
    private static function formatCurlHeaders(array $headers): array
    {
        $result = [];

        foreach ($headers as $name => $value) {
            $result[] = $name . ': ' . $value;
        }

        return $result;
    }

    /**
     * @param null|array<string, mixed>|string $postFields
     */
    private static function shouldUseUploadRequestPath(string $method, null|array|string $postFields): bool
    {
        return in_array($method, ['POST', 'PUT', 'PATCH'], true)
            && is_array($postFields)
            && self::containsFile($postFields);
    }

    /**
     * 是否包含文件上传.
     *
     * @param array<string, mixed> $data
     */
    private static function containsFile(array $data): bool
    {
        foreach ($data as $value) {
            if ($value instanceof \CURLFile) {
                return true;
            }

            if (is_string($value) && str_starts_with($value, '@')) {
                return true;
            }
        }
        return false;
    }
}
