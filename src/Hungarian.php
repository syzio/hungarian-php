<?php

declare(strict_types=1);

namespace Oizys\Hungarian;

use Deprecated;
use InvalidArgumentException;

/**
 * Kuhn-Munkres (Hungarian) algorithm for the assignment problem, O(n^3).
 *
 * Supports square/rectangular matrices, INF for forbidden cells, and
 * minimize/maximize via Mode.
 */
class Hungarian
{
    #[Deprecated(message: 'use Mode::Minimize instead', since: '1.1.0')]
    public const string MODE_MINIMIZE = 'minimize';

    #[Deprecated(message: 'use Mode::Maximize instead', since: '1.1.0')]
    public const string MODE_MAXIMIZE = 'maximize';

    private readonly Mode $mode;

    /**
     * @param  string|Mode  $mode  String accepted for BC with the deprecated MODE_* constants.
     *
     * @throws InvalidArgumentException If $mode is an invalid string.
     */
    public function __construct(string|Mode $mode = Mode::Minimize)
    {
        if (\is_string($mode)) {
            $mode = Mode::tryFrom($mode) ?? throw new InvalidArgumentException(
                "The mode must be Mode::Minimize or Mode::Maximize, \"{$mode}\" given."
            );
        }

        $this->mode = $mode;
    }

    /**
     * Solve the assignment problem for the given cost matrix.
     *
     * All working memory is local to this method — no state is retained
     * between calls, making this safe for long-running processes.
     *
     * @param  array<int, array<int, int|float>>  $matrix  Cost matrix (square or rectangular).
     *
     * @throws InvalidMatrixException If the matrix is invalid.
     */
    public function solve(array $matrix): Result
    {
        $this->validate($matrix);

        $rows = \count($matrix);

        if ($rows === 0) {
            return new Result([], 0);
        }

        $cols = \count($matrix[0]);

        $original = $matrix;

        // Negate before sanitizing, or a forbidden cell becomes the *most* attractive once minimized.
        if ($this->mode === Mode::Maximize) {
            $matrix = $this->negate($matrix);
        }

        $matrix = $this->sanitize($matrix, $rows, $cols);

        $n = max($rows, $cols);
        if ($rows !== $cols) {
            $matrix = $this->pad($matrix, $rows, $cols, $n);
        }

        $raw = $this->munkres($matrix, $n);

        // Drop dummy rows/columns from padding and forbidden (INF) assignments.
        $assignments = [];
        $cost = 0;
        foreach ($raw as $pair) {
            $row = $pair[0];
            $col = $pair[1];

            if ($row >= $rows || $col >= $cols) {
                continue;
            }

            if (is_infinite($original[$row][$col])) {
                continue;
            }

            $assignments[] = $pair;
            $cost += $original[$row][$col];
        }

        return new Result($assignments, $cost);
    }

    /**
     * Core Kuhn-Munkres algorithm — O(n^3).
     *
     * Uses the potential (dual variable) formulation with augmenting paths.
     * All arrays are local — nothing is stored on $this.
     *
     * @param  array<int, array<int, int|float>>  $matrix
     * @return array<int, array{int, int}>
     */
    private function munkres(array $matrix, int $n): array
    {
        // Potentials that keep every reduced cost non-negative.
        $u = array_fill(0, $n + 1, 0);
        $v = array_fill(0, $n + 1, 0);

        // Row assigned to each column (0 = none), and each column's predecessor for backtracking.
        $match = array_fill(0, $n + 1, 0);
        $parent = array_fill(0, $n + 1, 0);

        for ($i = 1; $i <= $n; $i++) {
            $slack = array_fill(0, $n + 1, INF);
            $visited = array_fill(0, $n + 1, false);

            $match[0] = $i;
            $col = 0;

            do {
                $visited[$col] = true;
                $row = $match[$col];
                $delta = INF;
                $next = 0;

                for ($j = 1; $j <= $n; $j++) {
                    if ($visited[$j]) {
                        continue;
                    }

                    $reduced = $matrix[$row - 1][$j - 1] - $u[$row] - $v[$j];

                    if ($reduced < $slack[$j]) {
                        $slack[$j] = $reduced;
                        $parent[$j] = $col;
                    }

                    if ($slack[$j] < $delta) {
                        $delta = $slack[$j];
                        $next = $j;
                    }
                }

                for ($j = 0; $j <= $n; $j++) {
                    if ($visited[$j]) {
                        $u[$match[$j]] += $delta;
                        $v[$j] -= $delta;
                    } else {
                        $slack[$j] -= $delta;
                    }
                }

                $col = $next;
            } while ($match[$col] !== 0);

            // Flip the matching along the augmenting path.
            do {
                $next = $parent[$col];
                $match[$col] = $match[$next];
                $col = $next;
            } while ($col !== 0);
        }

        $result = array_fill(0, $n, [0, 0]);
        for ($j = 1; $j <= $n; $j++) {
            $result[$match[$j] - 1] = [$match[$j] - 1, $j - 1];
        }

        return $result;
    }

    /**
     * Replace INF values with a large finite sentinel so arithmetic stays valid.
     * Sentinel = (sum of absolute finite values + 1) * max dimension.
     *
     * @param  array<int, array<int, int|float>>  $matrix
     * @return array<int, array<int, int|float>>
     */
    private function sanitize(array $matrix, int $rows, int $cols): array
    {
        $infinite = false;
        $sum = 0;

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                if (is_infinite($matrix[$i][$j])) {
                    $infinite = true;
                } else {
                    $sum += abs($matrix[$i][$j]);
                }
            }
        }

        if (! $infinite) {
            return $matrix;
        }

        $sentinel = ($sum + 1) * max($rows, $cols);

        for ($i = 0; $i < $rows; $i++) {
            for ($j = 0; $j < $cols; $j++) {
                if (is_infinite($matrix[$i][$j])) {
                    $matrix[$i][$j] = $sentinel;
                }
            }
        }

        return $matrix;
    }

    /**
     * Pad a rectangular matrix to square with zero-cost dummy cells.
     *
     * @param  array<int, array<int, int|float>>  $matrix
     * @return array<int, array<int, int|float>>
     */
    private function pad(array $matrix, int $rows, int $cols, int $n): array
    {
        if ($cols < $n) {
            for ($i = 0; $i < $rows; $i++) {
                for ($j = $cols; $j < $n; $j++) {
                    $matrix[$i][$j] = 0;
                }
            }
        }

        if ($rows < $n) {
            $filler = array_fill(0, $n, 0);
            for ($i = $rows; $i < $n; $i++) {
                $matrix[$i] = $filler;
            }
        }

        return $matrix;
    }

    /**
     * Validate matrix structure: sequential keys, consistent row lengths, and
     * finite int/float values (INF is allowed as a forbidden-cell marker).
     *
     * @param  array<mixed>  $matrix
     *
     * @throws InvalidMatrixException
     */
    private function validate(array $matrix): void
    {
        $rows = \count($matrix);

        if ($rows === 0) {
            return;
        }

        if (! array_is_list($matrix)) {
            throw new InvalidMatrixException('The matrix must be a sequential, integer-indexed array.');
        }

        $cols = null;
        foreach ($matrix as $ri => $row) {
            if (! \is_array($row)) {
                $type = \gettype($row);
                throw new InvalidMatrixException("Row {$ri} must be an array, {$type} given.");
            }

            $length = \count($row);

            if ($length === 0) {
                throw new InvalidMatrixException("Row {$ri} must not be empty.");
            }

            if (! array_is_list($row)) {
                throw new InvalidMatrixException("Row {$ri} must be a sequential, integer-indexed array.");
            }

            if ($cols === null) {
                $cols = $length;
            } elseif ($length !== $cols) {
                throw new InvalidMatrixException("Row {$ri} must have {$cols} columns, {$length} given.");
            }

            foreach ($row as $ci => $value) {
                if (! \is_int($value) && ! \is_float($value)) {
                    $type = \gettype($value);
                    throw new InvalidMatrixException("The value at [{$ri}][{$ci}] must be an int or float, {$type} given.");
                }

                if (\is_float($value) && ! is_finite($value) && $value !== INF) {
                    $nan = is_nan($value) ? 'NAN' : '-INF';
                    throw new InvalidMatrixException("The value at [{$ri}][{$ci}] must be finite, {$nan} given.");
                }
            }
        }
    }

    /**
     * @param  array<int, array<int, int|float>>  $matrix
     * @return array<int, array<int, int|float>>
     */
    private function negate(array $matrix): array
    {
        $negated = [];
        foreach ($matrix as $i => $row) {
            $negated[$i] = [];
            foreach ($row as $j => $value) {
                $negated[$i][$j] = -$value;
            }
        }

        return $negated;
    }
}
