<?php
declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use YourVendor\Utils\Utils;

final class UtilsTest extends TestCase {
    public function testReverseString(): void {
        $this->assertSame("cba", Utils::reverseString("abc"));
    }
}
