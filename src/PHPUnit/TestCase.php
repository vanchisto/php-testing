<?php declare(strict_types=1);

namespace Vanchisto\Testing\PHPUnit;

use PHPUnit\Framework\TestCase as BaseTestCase;
use Vanchisto\Testing\PHPUnit\Traits\AssertTraits;

abstract class TestCase extends BaseTestCase
{
    use AssertTraits;
}
