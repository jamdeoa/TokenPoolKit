<?php
/**
 * Tests for TokenPoolKit
 */

use PHPUnit\Framework\TestCase;
use Tokenpoolkit\Tokenpoolkit;

class TokenpoolkitTest extends TestCase {
    private Tokenpoolkit $instance;

    protected function setUp(): void {
        $this->instance = new Tokenpoolkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Tokenpoolkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
