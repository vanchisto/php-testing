<?php declare(strict_types=1);

namespace Vanchisto\Testing\PHPUnit;

use Mockery\Adapter\Phpunit\MockeryTestCase as BaseMockeryTestCase;
use Vanchisto\Testing\PHPUnit\Traits\AssertTraits;

abstract class MockeryTestCase extends BaseMockeryTestCase
{
    use AssertTraits;
}
