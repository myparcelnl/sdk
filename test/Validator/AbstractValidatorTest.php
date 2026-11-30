<?php

declare(strict_types=1);

namespace MyParcelNL\Sdk\Test\Validator;

use MyParcelNL\Sdk\Exception\ValidationException;
use MyParcelNL\Sdk\Rule\Rule;
use MyParcelNL\Sdk\Validator\AbstractValidator;
use MyParcelNL\Sdk\Test\Bootstrap\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class TestRule extends Rule
{
    /**
     * @param  bool $validationSubject
     */
    public function validate($validationSubject): void
    {
        if ($validationSubject) {
            $this->addError('Error');
        }
    }
}

class AbstractValidatorTest extends TestCase
{
    /**
     * @return array
     */
    public static function provideValidatorData(): array
    {
        return [
            [
                [
                    new TestRule(),
                    new TestRule(),
                    new TestRule(),
                ],
            ],
        ];
    }

    /**
     * @param  array $rules
     *
     * @throws \Exception
     */
    #[DataProvider('provideValidatorData')]
    public function testValidator(array $rules): void
    {
        $testValidator               = $this->createAbstractValidator();
        $testValidator::$staticRules = $rules;

        (new $testValidator())
            ->validateAll(false)
            ->report();
        // Expecting no error to be thrown

        try {
            (new $testValidator())
                ->validateAll(true)
                ->report();

            self::fail('report() must throw a ValidationException.');
        } catch (ValidationException $e) {
            self::assertSame(['Error', 'Error', 'Error'], $e->getErrors());
        }
    }

    /**
     * @return \MyParcelNL\Sdk\Validator\AbstractValidator
     */
    protected function createAbstractValidator(): AbstractValidator
    {
        return new class extends AbstractValidator {
            /**
             * @see https://stackoverflow.com/a/49038436/10225966
             * @var \MyParcelNL\Sdk\Rule\Rule[]
             */
            public static $staticRules;

            /**
             * @return \MyParcelNL\Sdk\Rule\Rule[]
             */
            protected function getRules(): array
            {
                return self::$staticRules;
            }
        };
    }
}
