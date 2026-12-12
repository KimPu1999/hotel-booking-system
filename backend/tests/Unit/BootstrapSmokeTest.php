<?php

namespace Tests\Unit;

use Tests\TestCase;

class BootstrapSmokeTest extends TestCase
{
    public function test_application_boots(): void
    {
        $this->assertSame('LUXORA', config('app.name'));
    }
}
