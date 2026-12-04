<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Exception;

use Exception;
use Throwable;
use MyParcelNL\Sdk\Model\Connect\ConnectCallbackError;
use MyParcelNL\Sdk\Model\Connect\ConnectErrorCode;
use Symfony\Contracts\HttpClient\ResponseInterface;

/**
 * Everything that can go wrong in MyParcel Connect.
 *
 * One type, so you catch one thing. Which case it is, is in getErrorCode() when the failure came off
 * the wire, and in the message otherwise.
 *
 * The named constructors are the whole list of failures the flow can produce. Use them instead of
 * `new ConnectException(...)`, so every message reads the same wherever it is thrown.
 */
class ConnectException extends Exception
{
    /**
     * @var string|null The value as it came off the wire, for logging.
     */
    private $errorCode;

    /**
     * @var int|null Set only for a failed HTTP call.
     */
    private $statusCode;

    /**
     * @var array<string, mixed>
     */
    private $responseHeaders = [];

    /**
     * @var array<string, mixed>|null
     */
    private $responseBody;

    /**
     * The merchant, or their account, refused the connection.
     */
    public static function accessDenied(): self
    {
        return self::withCode(ConnectCallbackError::ACCESS_DENIED, 'The connection was denied');
    }

    /**
     * The merchant took too long. They have to start again.
     */
    public static function sessionExpired(): self
    {
        return self::withCode(ConnectCallbackError::SESSION_EXPIRED, 'The connect session expired, start again');
    }

    /**
     * MyParcel could not match the shop to a sales channel.
     */
    public static function invalidSalesChannel(): self
    {
        return self::withCode(ConnectErrorCode::INVALID_SALES_CHANNEL, 'MyParcel could not link this shop to a sales channel');
    }

    /**
     * Anything MyParcel could not handle, and anything we do not recognise.
     *
     * @param string|null $wireValue The unrecognised value, when there was one.
     */
    public static function serverError(?string $wireValue = null): self
    {
        $message = 'MyParcel could not complete the connection';

        if (null !== $wireValue && '' !== $wireValue) {
            $message .= sprintf(' (reported as "%s")', $wireValue);
        }

        return self::withCode(ConnectErrorCode::SERVER_ERROR, $message);
    }

    /**
     * Turn the error parameter of a callback into one of the cases above.
     *
     * The list is open ended, because the callback relays anything the identity provider produced.
     * So an unknown value becomes a server error, with the value kept in the message.
     *
     * @param string $error The raw value from the callback query.
     */
    public static function fromCallbackError(string $error): self
    {
        switch ($error) {
            case ConnectCallbackError::ACCESS_DENIED:
                return self::accessDenied();
            case ConnectCallbackError::SESSION_EXPIRED:
                return self::sessionExpired();
            case ConnectCallbackError::INVALID_SALES_CHANNEL:
                return self::invalidSalesChannel();
            case ConnectCallbackError::SERVER_ERROR:
                return self::serverError();
            default:
                return self::serverError($error);
        }
    }

    /**
     * The callback did not belong to a flow this shop started, or it arrived twice.
     *
     * @param \Throwable|null $previous The check that refused the callback, if it threw.
     */
    public static function invalidCallback(string $reason, ?Throwable $previous = null): self
    {
        return new self(sprintf('The connect callback was refused: %s', $reason), 0, $previous);
    }

    /**
     * MyParcel no longer has this connection. The merchant has to connect again.
     */
    public static function connectionRevoked(): self
    {
        return self::withCode(ConnectErrorCode::INVALID_GRANT, 'The connection was revoked, the shop has to connect again');
    }

    /**
     * There is no connection to use yet.
     */
    public static function notConnected(): self
    {
        return new self('This shop is not connected to MyParcel');
    }

    /**
     * The token MyParcel issued is bound to a different key than the one we hold.
     */
    public static function keyMismatch(): self
    {
        return new self('The access token is not bound to this shop\'s key');
    }

    /**
     * MyParcel asked for a nonce twice in a row, which one retry cannot fix.
     */
    public static function nonceRequired(): self
    {
        return self::withCode(ConnectErrorCode::USE_DPOP_NONCE, 'MyParcel keeps asking for a new nonce');
    }

    /**
     * The state could not be encrypted. Nothing a caller passed can cause this: the cipher and the
     * key are fixed and the plaintext can be anything, so openssl itself failed.
     */
    public static function encryptionFailed(): self
    {
        return new self('Could not encrypt the connect state');
    }

    /**
     * The stored state could not be read. Usually a changed or lost encryption key.
     */
    public static function decryptionFailed(): self
    {
        return new self('Could not decrypt the stored connect state, check the encryption key');
    }

    /**
     * A value the caller passed cannot be used.
     *
     * @param \Throwable|null $previous The exception that found the problem, if one did.
     */
    public static function invalidArgument(string $reason, ?Throwable $previous = null): self
    {
        return new self($reason, 0, $previous);
    }

    /**
     * This PHP installation cannot run Connect.
     */
    public static function unsupportedRuntime(string $reason): self
    {
        return new self($reason);
    }

    /**
     * A call to MyParcel failed. Carries what came back, so the caller can read an error code or a
     * DPoP-Nonce header off it.
     *
     * @param int                          $statusCode
     * @param array<string, string[]>      $headers    One list of values per header.
     * @param array<string, mixed>|null    $body       The decoded response body.
     * @param \Throwable|null              $previous   What failed while the SDK read the response, if anything.
     */
    public static function httpError(
        int $statusCode,
        array $headers = [],
        ?array $body = null,
        ?Throwable $previous = null
    ): self {
        $wireValue = isset($body['error']) && is_string($body['error']) ? $body['error'] : null;

        $exception                  = new self(sprintf('MyParcel answered %d', $statusCode), 0, $previous);
        $exception->errorCode       = $wireValue;
        $exception->statusCode      = $statusCode;
        $exception->responseHeaders = $headers;
        $exception->responseBody    = $body;

        return $exception;
    }

    /**
     * Make the exception for a connect call whose response is not a 200. Reads the status and the
     * headers from `$response`, and the body from `$content`.
     *
     * The header names are in lower case, as the Symfony HTTP client reports them: `dpop-nonce`.
     *
     * @todo janephp#1179: for a 400 of `/connect/token` with the content type `application/json`, the
     *       generated client throws a `TypeError`. When a Jane release fixes this, check if
     *       `ConnectService` can use the generated exceptions for the connect calls.
     *
     * @param ResponseInterface $response The response, with any status.
     * @param string            $content  The body of the response, as the caller read it.
     * @param \Throwable|null   $previous What failed while the SDK read the response, if anything.
     */
    public static function fromResponse(ResponseInterface $response, string $content, ?Throwable $previous = null): self
    {
        $body = json_decode($content, true);

        return self::httpError(
            $response->getStatusCode(),
            $response->getHeaders(false),
            is_array($body) ? $body : null,
            $previous
        );
    }

    /**
     * Copy the HTTP detail of a failed call onto a case that names it better.
     *
     * So a translated failure still reports the status, the body and the value MyParcel actually
     * wrote, which is what support needs, while the message says what it means.
     */
    public function withHttpContextOf(self $source): self
    {
        // A new one rather than a clone: PHP exceptions are uncloneable. The source becomes the
        // previous exception, so the chain back to what the HTTP layer said survives the rename.
        $exception                  = new self($this->getMessage(), $this->getCode(), $source);
        $exception->errorCode       = $source->getErrorCode();
        $exception->statusCode      = $source->getStatusCode();
        $exception->responseHeaders = $source->getResponseHeaders();
        $exception->responseBody    = $source->getResponseBody();

        return $exception;
    }

    /**
     * The call never reached MyParcel: no DNS, no route, no TLS, or it timed out.
     *
     * @param \Throwable|null $previous The exception of the HTTP client, such as a timeout.
     */
    public static function networkFailure(string $reason, ?Throwable $previous = null): self
    {
        $exception             = new self(sprintf('Could not reach MyParcel: %s', $reason), 0, $previous);
        $exception->statusCode = 0;

        return $exception;
    }

    /**
     * The value as MyParcel wrote it, for a log line. Null when the failure was local.
     */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    /**
     * The HTTP status, when the failure was a call to MyParcel.
     */
    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    /**
     * @return array<string, mixed>
     */
    public function getResponseHeaders(): array
    {
        return $this->responseHeaders;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getResponseBody(): ?array
    {
        return $this->responseBody;
    }

    private static function withCode(string $errorCode, string $message): self
    {
        $exception            = new self($message);
        $exception->errorCode = $errorCode;

        return $exception;
    }
}
