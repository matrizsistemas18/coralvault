<?php
/**
 * Tests for coralvault
 */

use PHPUnit\Framework\TestCase;
use Coralvault\Coralvault;

class CoralvaultTest extends TestCase {
    private Coralvault $instance;

    protected function setUp(): void {
        $this->instance = new Coralvault(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Coralvault::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
