<?php

declare(strict_types = 1);

namespace Src\Components\Contracts;

use PhpTui\Term\Event;
use PhpTui\Tui\Widget\Widget;

interface Component
{
    public function build(): Widget;

    public function handle(Event $event): void;
}
