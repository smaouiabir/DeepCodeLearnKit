<?php
/**
 * Tests for DeepCodeLearnKit
 */

use PHPUnit\Framework\TestCase;
use Deepcodelearnkit\Deepcodelearnkit;

class DeepcodelearnkitTest extends TestCase {
    private Deepcodelearnkit $instance;

    protected function setUp(): void {
        $this->instance = new Deepcodelearnkit(['verbose' => false]);
    }

    public function testCanCreateInstance(): void {
        $this->assertInstanceOf(Deepcodelearnkit::class, $this->instance);
    }

    public function testExecuteReturnsSuccess(): void {
        $result = $this->instance->execute();
        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('message', $result);
    }
}
