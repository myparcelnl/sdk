<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Services\Ecommerce;

use JsonException;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Command;
use MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Normalizer\JaneObjectNormalizer;
use MyParcelNL\Sdk\Exception\InvalidCommandException;
use MyParcelNL\Sdk\Exception\UnknownCommandException;
use Symfony\Component\Serializer\Normalizer\ArrayDenormalizer;
use Symfony\Component\Serializer\Serializer;
use TypeError;

/**
 * Reads the body of a command that MyParcel sends to your commandEndpoint into its generated model.
 *
 * Run CommandRequestVerifier::verify() first: this reads the body, it does not authenticate it.
 *
 *     try {
 *         $command = (new CommandReader())->read($rawBody);
 *     } catch (UnknownCommandException $exception) {
 *         // reply 404
 *     } catch (InvalidCommandException $exception) {
 *         // reply 400
 *     }
 *
 *     if ($command instanceof OrderShipmentsCommand) {
 *         // reply 202, then handle it
 *     }
 */
final class CommandReader
{
    /**
     * @var \Symfony\Component\Serializer\Serializer
     */
    private $serializer;

    public function __construct()
    {
        $this->serializer = new Serializer([new ArrayDenormalizer(), new JaneObjectNormalizer()]);
    }

    /**
     * Read a command body into the model for its type, such as OrderShipmentsCommand.
     *
     * An enum value the SDK does not know stays the raw string, so a new value from MyParcel does
     * not stop the read.
     *
     * A scalar of another type than the spec is converted to the type of the field when PHP can do
     * that without loss: `"2"` becomes `2` for an integer field. A number that loses its fraction,
     * such as `2.5` for an integer field, stops the read.
     *
     * @param  string $body The raw request body, exactly as received.
     * @return \MyParcelNL\Sdk\Client\Generated\Jane\EcommerceApi\Model\Command The model for the
     *         command type, a subclass such as `OrderShipmentsCommand`. Never a plain `Command`.
     * @throws \MyParcelNL\Sdk\Exception\UnknownCommandException For a type this SDK version does not know.
     * @throws \MyParcelNL\Sdk\Exception\InvalidCommandException For a body that is not a command.
     */
    public function read(string $body): Command
    {
        try {
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $exception) {
            throw new InvalidCommandException('The command body is not JSON: ' . $exception->getMessage(), 0, $exception);
        }

        if (!is_array($data) || array_is_list($data)) {
            throw new InvalidCommandException('The command body is not a JSON object');
        }

        // The type picks the model, so it is checked here and not left to the generated code.
        if (!isset($data['type']) || !is_string($data['type'])) {
            throw new InvalidCommandException('The command has no type');
        }

        // The generated code does not declare strict types, so PHP converts a scalar of another type
        // to the type of the field. PHP reports a number that loses its fraction as a deprecation,
        // and this handler makes it a failure.
        // @todo INT-783: when the fixer adds strict types to the generated code, PHP throws a
        //  TypeError for every value of another type. Then remove this handler.
        $previousHandler = set_error_handler(
            static function (int $level, string $message, string $file = '', int $line = 0) use (&$previousHandler): bool {
                if (str_contains($message, 'loses precision')) {
                    throw new InvalidCommandException('A command field has a number with a fraction where the spec has an integer: ' . $message);
                }

                // Another deprecation is not ours: give it to the handler that was there.
                return null !== $previousHandler && false !== $previousHandler($level, $message, $file, $line);
            },
            E_DEPRECATED
        );

        // Jane does not check a required field when it reads (janephp#1126): the config validates only
        // a request that goes out (`ValidationOption::NormalizeOnly` in `.jane-openapi`). A missing
        // field stays uninitialized.
        try {
            $command = $this->serializer->denormalize($data, Command::class);
        } catch (TypeError $error) {
            throw new InvalidCommandException('A command field has the wrong type: ' . $error->getMessage(), 0, $error);
        } finally {
            restore_error_handler();
        }

        // The generated normalizer picks the model from the spec's discriminator mapping, and falls
        // back to the base model for a type the mapping does not name.
        if (Command::class === get_class($command)) {
            throw new UnknownCommandException($command->type);
        }

        return $command;
    }
}
