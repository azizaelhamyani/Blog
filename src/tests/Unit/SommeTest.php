<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\SommeService;
class SommeTest extends TestCase
{
    
    public function test_add_is_working(): void
    {
        $service = new SommeService();
        $this->assertEquals(11,$service->somme(4,7));
    }
}