<?php

declare(strict_types=1);

namespace Oizys\Hungarian;

enum Mode: string
{
    case Minimize = 'minimize';

    case Maximize = 'maximize';
}
