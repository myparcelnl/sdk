<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Exception;

/**
 * A command body that CommandReader cannot read: no JSON object, no `type`, or a field with a value
 * that PHP cannot convert to the type of the field without loss.
 *
 * Reply 400, so MyParcel drops the command instead of sending it again.
 */
final class InvalidCommandException extends \Exception implements CommandResponseInterface
{
    public function getStatusCode(): int
    {
        return 400;
    }
}
