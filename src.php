<?php
declare(strict_types=1);

use Illuminate\Support\Collection;

function invoice(Collection $rows, int $tenant, int $id): ?array
{
    if ($tenant < 1 || $id < 1) throw new InvalidArgumentException('invalid_id');
    $row = $rows->whereStrict('tenant', $tenant)->whereStrict('id', $id)->first();
    if ($row === null) return null;
    return ['id' => $row['id'], 'total' => $row['total']];
}
