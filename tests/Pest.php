<?php

declare(strict_types=1);

use Oizys\Hungarian\Result;

/**
 * Check that a Result is a valid assignment for the matrix. Rows are sorted,
 * each row and column is used at most once, no INF cell is assigned, and
 * cost() equals the sum of the assigned cells. Optimality is not checked.
 */
expect()->extend('toBeValidFor', function (array $matrix): object {
    $result = $this->value;
    expect($result)->toBeInstanceOf(Result::class);

    $rows = array_column($result->assignments(), 0);
    $cols = array_column($result->assignments(), 1);

    $sorted = $rows;
    sort($sorted);

    expect($rows)
        ->toBe($sorted, 'Assignments must be sorted by row.')
        ->toBe(array_unique($rows), 'Each row must be assigned at most once.')
        ->and($cols)->toBe(array_unique($cols), 'Each column must be assigned at most once.');

    $sum = 0;
    foreach ($result as [$row, $col]) {
        $value = $matrix[$row][$col] ?? null;

        expect($value)
            ->not->toBeNull("The cell at [{$row}][{$col}] must be inside the matrix.")
            ->not->toBe(INF, "The cell at [{$row}][{$col}] must not be INF.");

        $sum += $value;
    }

    expect($result->cost())->toEqualWithDelta($sum, 1e-9, 'The cost must equal the sum of the assigned cells.');

    return $this;
});
