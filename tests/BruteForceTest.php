<?php

declare(strict_types=1);

use Oizys\Hungarian\Hungarian;
use Oizys\Hungarian\Mode;
use Random\Engine\Mt19937;
use Random\Randomizer;

test('matches brute force on random matrices', function (Mode $mode): void {
    /*
     * Reference solver. Pad the matrix to a square, try every permutation of
     * columns, and keep the one with the most non-INF cells, then the best
     * cost. Hungarian::solve() makes the same trade-off. Returns [count, cost].
     */
    $reference = static function (array $matrix, Mode $mode): array {
        $size = max(\count($matrix), \count($matrix[0]));

        // Build every permutation of 0..size-1 by inserting each index at every position.
        $permutations = [[]];
        for ($index = 0; $index < $size; $index++) {
            $longer = [];
            foreach ($permutations as $permutation) {
                for ($position = 0; $position <= $index; $position++) {
                    $longer[] = array_merge(\array_slice($permutation, 0, $position), [$index], \array_slice($permutation, $position));
                }
            }
            $permutations = $longer;
        }

        $sign = $mode === Mode::Minimize ? 1 : -1;
        $most = -1;
        $best = 0;

        foreach ($permutations as $columns) {
            $count = 0;
            $cost = 0;

            foreach ($columns as $row => $col) {
                // Padding cells fall outside the matrix and count as unassigned, like INF.
                $value = $matrix[$row][$col] ?? INF;

                if (! is_infinite($value)) {
                    $count++;
                    $cost += $value;
                }
            }

            $better = $count > $most
                || ($count === $most && $sign * $cost < $sign * $best);

            if ($better) {
                $most = $count;
                $best = $cost;
            }
        }

        return [$most, $best];
    };

    $random = new Randomizer(new Mt19937(20260807));
    $solver = new Hungarian($mode);

    for ($case = 0; $case < 250; $case++) {
        $rows = $random->getInt(1, 6);
        $cols = $random->getInt(1, 6);
        $floats = $random->nextFloat() < 0.25;
        $chance = $random->getInt(0, 2) * 0.2;

        $matrix = [];
        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                $value = $floats ? $random->getInt(-500, 500) / 10 : $random->getInt(-50, 50);
                $matrix[$i][$j] = $random->nextFloat() < $chance ? INF : $value;
            }
        }

        [$count, $cost] = $reference($matrix, $mode);
        $result = $solver->solve($matrix);
        $message = "Case {$case}: ".var_export($matrix, true);

        expect($result)->toBeValidFor($matrix)
            ->toHaveCount($count, $message)
            ->and($result->cost())->toEqualWithDelta($cost, 1e-9, $message);
    }
})->with([
    'minimize' => [Mode::Minimize],
    'maximize' => [Mode::Maximize],
]);
