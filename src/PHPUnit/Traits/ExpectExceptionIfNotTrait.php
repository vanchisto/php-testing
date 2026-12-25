<?php declare(strict_types=1);

namespace Vanchisto\Testing\PHPUnit\Traits;

use Exception;
use Throwable;

/**
 * @mixin \PHPUnit\Framework\TestCase
 */
trait ExpectExceptionIfNotTrait
{
    /**
     * @param bool $value
     * @param class-string<Throwable> $exceptionClass
     * @return void
     */
    final protected function expectExceptionIfNot(bool $value, string $exceptionClass): void
    {
        if (!$value) {
            $this->expectException($exceptionClass);
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param bool $value
     * @param int $exceptionCode
     * @return void
     */
    final protected function expectExceptionCodeIfNot(bool $value, int $exceptionCode): void
    {
        if (!$value) {
            $this->expectExceptionCode($exceptionCode);
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param bool $value
     * @param string $exceptionMessage
     * @return void
     */
    final protected function expectExceptionMessageIsIfNot(bool $value, string $exceptionMessage): void
    {
        if (!$value) {
            $this->expectExceptionMessageIs($exceptionMessage);
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param bool $value
     * @param string $exceptionMessage
     * @return void
     */
    final protected function expectExceptionMessageIsOrContainsIfNot(bool $value, string $exceptionMessage): void
    {
        if (!$value) {
            $this->expectExceptionMessageIsOrContains($exceptionMessage);
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param bool $value
     * @param string $exceptionMessagePattern
     * @return void
     */
    final protected function expectExceptionMessageMatchesIfNot(bool $value, string $exceptionMessagePattern): void
    {
        if (!$value) {
            $this->expectExceptionMessageMatches($exceptionMessagePattern);
        } else {
            $this->addToAssertionCount(1);
        }
    }

    /**
     * @param bool $value
     * @param Exception $exception
     * @return void
     */
    final protected function expectExceptionObjectIfNot(bool $value, Exception $exception): void
    {
        if (!$value) {
            $this->expectExceptionObject($exception);
        } else {
            $this->addToAssertionCount(1);
        }
    }
}
