<?php
/**
 * Tests for onchaindatasdk
 */

use PHPUnit\Framework\TestCase;
use Onchaindatasdk\Onchaindatasdk;

class OnchaindatasdkTest extends TestCase {
    private Onchaindatasdk $instance;

    protected function setUp(): void {
        $this->instance = new Onchaindatasdk(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Onchaindatasdk::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
