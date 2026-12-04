<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Model\Connect;

use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse400AnyOf0Error;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse400AnyOf1Error;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse400AnyOf2Error;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse400AnyOf3Error;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostJsonResponse500Error;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\ConnectTokenPostResponse401Error;

/**
 * The error values /connect/token and /connect/refresh return in the body.
 *
 * Only these come back as {"error": "..."}. A wrong request shape answers with a problem+json body
 * instead, which has no error member at all.
 *
 * One place to read them from. Each constant points at the enum that Jane generates from the spec
 * of /connect/token: one per `anyOf` branch of the 400, and one for the 401 and the 500.
 */
class ConnectErrorCode
{
    /**
     * The identity provider wants a nonce in the proof. Retry once with the DPoP-Nonce it sent back.
     */
    public const USE_DPOP_NONCE = ConnectTokenPostJsonResponse400AnyOf3Error::UseDpopNonce->value;

    /**
     * At /connect/token: the code is unknown or expired. At /connect/refresh: the connection is gone.
     */
    public const INVALID_GRANT = ConnectTokenPostJsonResponse400AnyOf1Error::InvalidGrant->value;

    /**
     * Our proof was refused. A retry with the same proof cannot help.
     */
    public const INVALID_DPOP_PROOF = ConnectTokenPostResponse401Error::InvalidDpopProof->value;

    /**
     * MyParcel could not link the shop to a sales channel.
     */
    public const INVALID_SALES_CHANNEL = ConnectTokenPostJsonResponse400AnyOf2Error::InvalidSalesChannel->value;

    /**
     * Declared by the service but not thrown by it today.
     */
    public const INVALID_CODE = ConnectTokenPostJsonResponse400AnyOf0Error::InvalidCode->value;

    /**
     * Anything MyParcel could not complete.
     */
    public const SERVER_ERROR = ConnectTokenPostJsonResponse500Error::ServerError->value;

    /**
     * @return string[]
     */
    public static function getAllowableEnumValues(): array
    {
        return [
            self::USE_DPOP_NONCE,
            self::INVALID_GRANT,
            self::INVALID_DPOP_PROOF,
            self::INVALID_SALES_CHANNEL,
            self::INVALID_CODE,
            self::SERVER_ERROR,
        ];
    }
}
