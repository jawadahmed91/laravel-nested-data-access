<?php

declare(strict_types=1);

namespace LaravelExamples\NestedDataAccess\Tests;

use LaravelExamples\NestedDataAccess\ShipmentStatuses;
use PHPUnit\Framework\TestCase;

final class ShipmentStatusesTest extends TestCase
{
    public function test_skips_missing_and_invalid_nested_values(): void
    {
        $data = ['shipments' => [['tracking' => ['status' => 'sent']], [], ['tracking' => ['status' => 12]]]];
        self::assertSame(['sent'], (new ShipmentStatuses())->extract($data));
    }

    public function test_defaults_to_an_empty_list(): void
    {
        self::assertSame([], (new ShipmentStatuses())->extract([]));
    }
}
