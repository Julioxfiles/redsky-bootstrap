<?php

declare(strict_types=1);

namespace RedSky\Bootstrap;

use RedSky\View\Contracts\UiLibrary;

final class BootstrapLibrary implements UiLibrary
{
    public function name(): string
    {
        return 'bootstrap';
    }
}

