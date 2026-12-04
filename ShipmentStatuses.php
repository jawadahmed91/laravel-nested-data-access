<?php

declare(strict_types=1);

namespace LaravelExamples\NestedDataAccess;

final class ShipmentStatuses
{
    public function extract(array $payload): array
    {
        $statuses = data_get($payload, 'shipments.*.tracking.status', []);

        return array_values(array_filter($statuses, static fn ($status): bool =>
            is_string($status) && $status !== ''
        ));
    }
}
