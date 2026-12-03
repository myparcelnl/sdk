<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Model\Connect;

use DateTimeImmutable;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectRefreshPostResponse200;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Normalizer\JaneObjectNormalizer;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Runtime\Normalizer\ValidatorRegistry;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\ConnectRefreshPostResponse200Constraint;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Validator\ConnectTokenPostResponse200Constraint;
use MyParcelNL\Sdk\Exception\ConnectException;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use Symfony\Component\Validator\Constraint;

/**
 * What /connect/token and /connect/refresh answer with.
 *
 * The two answers are generated as separate models, because a refresh does not repeat the
 * connectionId. This holds either one, so the rest of the SDK has one type to read a token off.
 *
 * It adds the two things the generated models cannot carry: the DPoP-Nonce, which is a response
 * header rather than a body field, and the connectionId being absent on a refresh.
 */
final class ConnectTokenResponse
{
    /**
     * @var \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectRefreshPostResponse200|\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200
     */
    private $model;

    /**
     * @var string|null
     */
    private $connectionId;

    /**
     * @var string|null
     */
    private $dpopNonce;

    /**
     * @var int Epoch seconds when the answer was read, which the expiries count from.
     */
    private $receivedAt;

    /**
     * @param \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectRefreshPostResponse200|\MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse200 $model
     */
    private function __construct($model, ?string $connectionId, ?string $dpopNonce)
    {
        $this->model        = $model;
        $this->connectionId = $connectionId;
        $this->dpopNonce    = $dpopNonce;
        // MyParcel counts from when it built the answer, so the expiries come out late by the network
        // delay. Accepted: the refresh leeway and the month of reconnect notice cover a few seconds.
        $this->receivedAt   = time();
    }

    /**
     * Wrap what `/connect/token` answered.
     *
     * @param  array<string, mixed> $body      The decoded body of the answer.
     * @param  string|null          $dpopNonce The DPoP-Nonce response header, when one was sent.
     * @throws \MyParcelNL\Sdk\Exception\ConnectException When the body is not a token of the spec.
     */
    public static function fromExchange(array $body, ?string $dpopNonce = null): self
    {
        /** @var ConnectTokenPostResponse200 $model */
        $model = self::read($body, ConnectTokenPostResponse200::class, new ConnectTokenPostResponse200Constraint());

        return new self($model, $model->connectionId, $dpopNonce);
    }

    /**
     * Wrap what `/connect/refresh` answered.
     *
     * @param  array<string, mixed> $body      The decoded body of the answer.
     * @param  string|null          $dpopNonce The DPoP-Nonce response header, when one was sent.
     * @throws \MyParcelNL\Sdk\Exception\ConnectException When the body is not a token of the spec.
     */
    public static function fromRefresh(array $body, ?string $dpopNonce = null): self
    {
        return new self(
            self::read($body, ConnectRefreshPostResponse200::class, new ConnectRefreshPostResponse200Constraint()),
            null,
            $dpopNonce
        );
    }

    public function getAccessToken(): string
    {
        return $this->model->accessToken;
    }

    /**
     * Null on a refresh answer. The value from the exchange stays valid, so keep the stored one.
     */
    public function getConnectionId(): ?string
    {
        return $this->connectionId;
    }

    /**
     * How long the access token lasts, in seconds from now.
     */
    public function getExpiresIn(): int
    {
        return $this->model->expiresIn;
    }

    /**
     * Get when the access token expires, in UTC.
     */
    public function getExpiresAt(): DateTimeImmutable
    {
        return new DateTimeImmutable('@' . ($this->receivedAt + $this->getExpiresIn()));
    }

    /**
     * Get how long the refresh token lasts, in seconds from now.
     */
    public function getRefreshExpiresIn(): int
    {
        return $this->model->refreshExpiresIn;
    }

    /**
     * Get when the refresh token expires, in UTC.
     */
    public function getRefreshExpiresAt(): DateTimeImmutable
    {
        return new DateTimeImmutable('@' . ($this->receivedAt + $this->getRefreshExpiresIn()));
    }

    public function getScope(): string
    {
        return $this->model->scope;
    }

    /**
     * Get the DPoP-Nonce header, when MyParcel sent one. Store it and put it in the next proof.
     */
    public function getDpopNonce(): ?string
    {
        return $this->dpopNonce;
    }

    /**
     * Check a body against the spec, and read it into its generated model.
     *
     * The generated models check a value when it goes out, not when it comes in. So this runs the
     * generated constraint of the spec on the body that MyParcel sent, before it reads the body.
     *
     * This is stricter than the other reads of the SDK, which keep a value that the spec does not
     * have. The SDK sends the token as a DPoP token, so it refuses an answer with another
     * `tokenType`.
     *
     * @param  array<string, mixed> $body
     * @param  class-string         $class
     * @return object
     * @throws \MyParcelNL\Sdk\Exception\ConnectException
     */
    private static function read(array $body, string $class, Constraint $constraint)
    {
        $violations = ValidatorRegistry::get()->validate($body, $constraint);

        if ($violations->count() > 0) {
            $problems = [];

            foreach ($violations as $violation) {
                $problems[] = trim($violation->getPropertyPath() . ' ' . $violation->getMessage());
            }

            throw ConnectException::invalidArgument(
                sprintf('MyParcel returned an unusable token: %s', implode('; ', $problems))
            );
        }

        return (new Serializer([new ArrayDenormalizer(), new JaneObjectNormalizer()]))->denormalize($body, $class);
    }
}
