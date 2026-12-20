<?php
/**
 * Tests for opalforge
 */

use PHPUnit\Framework\TestCase;
use Opalforge\Opalforge;

class OpalforgeTest extends TestCase {
    private Opalforge $instance;

    protected function setUp(): void {
        $this->instance = new Opalforge(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Opalforge::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
