<?php

declare(strict_types=1);

namespace Oizys\Hungarian;

use InvalidArgumentException;

/**
 * Thrown when a matrix passed to Hungarian::solve() fails structural validation.
 */
class InvalidMatrixException extends InvalidArgumentException {}
