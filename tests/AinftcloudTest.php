<?php
/**
 * Tests for AINFTCloud
 */

use PHPUnit\Framework\TestCase;
use Ainftcloud\Ainftcloud;

class AinftcloudTest extends TestCase {
    private Ainftcloud $instance;

    protected function setUp(): void {
        $this->instance = new Ainftcloud(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftcloud::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
