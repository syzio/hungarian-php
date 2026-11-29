<?php

declare(strict_types=1);

use Oizys\Hungarian\Hungarian;
use Oizys\Hungarian\InvalidMatrixException;
use Oizys\Hungarian\Mode;

// ---------------------------------------------------------------
// README example
// ---------------------------------------------------------------

test('README example', function (): void {
    $result = (new Hungarian)->solve([
        [82, 83, 69, 92],
        [77, 37, 49, 92],
        [11, 69, 5, 86],
        [8, 9, 98, 23],
    ]);

    expect($result->cost())->toBe(140)
        ->and($result->assignments())->toBe([[0, 2], [1, 1], [2, 0], [3, 3]])
        ->and($result->map())->toBe([0 => 2, 1 => 1, 2 => 0, 3 => 3])
        ->and($result)->toHaveCount(4)
        ->and(iterator_to_array($result))->toBe($result->assignments())
        ->and(json_encode($result))->toBe('{"assignments":[[0,2],[1,1],[2,0],[3,3]],"cost":140}')
        ->and((string) $result)->toBe('4 assignments, cost: 140');
});

test('empty matrix', function (): void {
    $result = (new Hungarian)->solve([]);

    expect($result->cost())->toBe(0)
        ->and($result->assignments())->toBe([])
        ->and($result->map())->toBe([])
        ->and($result)->toHaveCount(0)
        ->and(json_encode($result))->toBe('{"assignments":[],"cost":0}')
        ->and((string) $result)->toBe('0 assignments, cost: 0');
});

// ---------------------------------------------------------------
// Known optimal solutions. Each case is [matrix, cost, assignment count].
// ---------------------------------------------------------------

test('minimize', function (array $matrix, int|float $cost, int $count): void {
    $result = (new Hungarian)->solve($matrix);

    expect($result)->toBeValidFor($matrix)
        ->toHaveCount($count)
        ->and($result->cost())->toEqualWithDelta($cost, 1e-9);
})->with([
    '1x1' => [[[42]], 42, 1],
    '2x2' => [[[1, 2], [3, 4]], 5, 2],
    '3x3' => [[[10, 5, 13], [3, 7, 2], [8, 12, 6]], 14, 3],
    '5x5' => [[
        [7, 53, 183, 439, 863],
        [497, 383, 563, 79, 973],
        [287, 63, 343, 169, 583],
        [627, 343, 773, 959, 943],
        [767, 473, 103, 699, 303],
    ], 1075, 5],
    'all zeros' => [[[0, 0, 0], [0, 0, 0], [0, 0, 0]], 0, 3],
    'identity-like' => [[[0, 100, 100], [100, 0, 100], [100, 100, 0]], 0, 3],
    'floats' => [[[1.5, 2.7], [3.1, 0.8]], 2.3, 2],
    'negatives' => [[[-1, -2], [-3, -4]], -5, 2],
    'reference 5x5 #1' => [[
        [1, 2, 3, 0, 1],
        [0, 2, 3, 12, 1],
        [3, 0, 1, 13, 1],
        [3, 1, 1, 12, 0],
        [3, 1, 1, 12, 0],
    ], 1, 5],
    'reference 5x5 #2' => [[
        [0, 2, 0, 0, 1],
        [0, 3, 12, 1, 1],
        [3, 1, 1, 13, 1],
        [3, 1, 1, 12, 0],
        [3, 1, 1, 12, 0],
    ], 2, 5],
    'reference 10x10 #1' => [[
        [-3, -3, -3, -3, -2, -2, -2, -2, -99, -99],
        [-3, -3, -3, -3, -5, -5, -5, -5, -2, -99],
        [-2, -2, -2, -2, -5, -5, -5, -5, -3, -99],
        [-2, -2, -2, -2, -5, -5, -5, -5, -99, -3],
        [-3, -3, -3, -3, -2, -2, -2, -2, -99, -5],
        [-4, -4, -4, -4, -3, -3, -3, -3, -1, -99],
        [-4, -4, -4, -4, -3, -3, -3, -3, -99, -1],
        [-4, -4, -4, -4, -1, -1, -1, -1, -99, -99],
        [-1, -1, -1, -1, -3, -3, -3, -3, -6, -99],
        [-3, -3, -3, -3, -1, -1, -1, -1, -99, -6],
    ], -231, 10],
    'reference 10x10 #2' => [[
        [-2, -2, -2, -2, -5, -5, -5, -5, -3, -99],
        [-2, -2, -2, -2, -5, -5, -5, -5, -99, -3],
        [-2, -2, -2, -2, -3, -3, -3, -3, -99, -99],
        [-3, -3, -3, -3, -5, -5, -5, -5, -8, -2],
        [-2, -2, -2, -2, -3, -3, -3, -3, -99, -8],
        [-3, -3, -3, -3, -1, -1, -1, -1, -99, -4],
        [-1, -1, -1, -1, -3, -3, -3, -3, -99, -99],
        [-3, -3, -3, -3, -1, -1, -1, -1, -6, -99],
        [-3, -3, -3, -3, -1, -1, -1, -1, -99, -6],
        [-1, -1, -1, -1, -3, -3, -3, -3, -7, -99],
    ], -227, 10],
    'reference 10x10 #3' => [[
        [-5, -5, -5, -5, -3, -3, -3, -3, -6, -2],
        [-2, -2, -2, -2, -3, -3, -3, -3, -99, -6],
        [-3, -3, -3, -3, -2, -2, -2, -2, -99, -99],
        [-2, -2, -2, -2, -3, -3, -3, -3, -11, -5],
        [-3, -3, -3, -3, -2, -2, -2, -2, -99, -11],
        [-3, -3, -3, -3, -4, -4, -4, -4, -1, -7],
        [-4, -4, -4, -4, -1, -1, -1, -1, -3, -99],
        [-3, -3, -3, -3, -4, -4, -4, -4, -9, -1],
        [-1, -1, -1, -1, -4, -4, -4, -4, -99, -9],
        [-4, -4, -4, -4, -1, -1, -1, -1, -10, -3],
    ], -229, 10],
    'tall 2x1' => [[[0], [11]], 0, 1],
    'wide 1x2' => [[[0, 1]], 0, 1],
    'tall 3x2' => [[[5, 10], [1, 8], [7, 3]], 4, 2],
    'wide 2x3' => [[[5, 1, 7], [10, 8, 3]], 4, 2],
    'INF forbidden cells' => [[
        [10, 2, INF, 15],
        [15, INF, INF, 2],
        [1, INF, INF, 4],
        [2, INF, INF, 10],
    ], 5, 3],
    'INF only' => [[[INF]], 0, 0],
    'INF where the full assignment costs more' => [[[1, INF], [2, 100]], 101, 2],
    'INF row in tall matrix' => [[[INF, INF], [1, 2], [3, 4]], 5, 2],
    'INF column in wide matrix' => [[[INF, 5, 1], [INF, 2, 3]], 3, 2],
]);

test('maximize', function (array $matrix, int $cost, int $count): void {
    $result = (new Hungarian(Mode::Maximize))->solve($matrix);

    expect($result)->toBeValidFor($matrix)
        ->toHaveCount($count)
        ->and($result->cost())->toBe($cost);
})->with([
    '3x3' => [[[10, 5, 13], [3, 7, 2], [8, 12, 6]], 28, 3],
    'negatives' => [[[-1, -2], [-3, -4]], -5, 2],
    'tall 3x2' => [[[5, 10], [1, 8], [7, 3]], 17, 2],
    'wide 2x3' => [[[5, 1, 7], [10, 8, 3]], 17, 2],
    'INF cell' => [[[1, INF], [1, 1]], 2, 2],
    'INF row' => [[[INF, INF], [1, 2]], 2, 1],
]);

// ---------------------------------------------------------------
// Mode
// ---------------------------------------------------------------

test('mode', function (string|Mode $mode, int $cost): void {
    expect((new Hungarian($mode))->solve([[1, 2], [3, 5]])->cost())->toBe($cost);
})->with([
    'Mode::Minimize' => [Mode::Minimize, 5],
    'Mode::Maximize' => [Mode::Maximize, 6],
    'legacy "minimize" string' => ['minimize', 5],
    'legacy "maximize" string' => ['maximize', 6],
]);

test('invalid mode string throws', function (): void {
    new Hungarian('invalid');
})->throws(InvalidArgumentException::class, 'The mode must be Mode::Minimize or Mode::Maximize, "invalid" given.');

test('instance is reusable across solves', function (): void {
    $solver = new Hungarian;

    expect($solver->solve([[1, 2], [3, 4]])->cost())->toBe(5)
        ->and($solver->solve([[10, 5, 13], [3, 7, 2], [8, 12, 6]])->cost())->toBe(14)
        ->and($solver->solve([[99]])->cost())->toBe(99);
});

// ---------------------------------------------------------------
// Validation
// ---------------------------------------------------------------

test('invalid matrix throws', function (array $matrix, string $message): void {
    expect(fn () => (new Hungarian)->solve($matrix))
        ->toThrow(InvalidMatrixException::class, $message);
})->with([
    'empty row' => [[[]], 'Row 0 must not be empty.'],
    'non-array row' => [[[1, 2], 'x'], 'Row 1 must be an array, string given.'],
    'string value' => [[[1, 'two'], [3, 4]], 'The value at [0][1] must be an int or float, string given.'],
    'bool value' => [[[1, true], [3, 4]], 'The value at [0][1] must be an int or float, boolean given.'],
    'associative rows' => [['a' => [1, 2], 'b' => [3, 4]], 'The matrix must be a sequential, integer-indexed array.'],
    'associative columns' => [[['x' => 1, 'y' => 2], ['x' => 3, 'y' => 4]], 'Row 0 must be a sequential, integer-indexed array.'],
    'jagged' => [[[1, 2, 3], [4, 5, 6], [7, 8]], 'Row 2 must have 3 columns, 2 given.'],
    'NAN' => [[[NAN, 1], [1, 1]], 'The value at [0][0] must be finite, NAN given.'],
    '-INF' => [[[-INF, 1], [1, 1]], 'The value at [0][0] must be finite, -INF given.'],
]);
