<?php
/**
 * Tests for AINFTSync
 */

use PHPUnit\Framework\TestCase;
use Ainftsync\Ainftsync;

class AinftsyncTest extends TestCase {
    private Ainftsync $instance;

    protected function setUp(): void {
        $this->instance = new Ainftsync(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Ainftsync::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
