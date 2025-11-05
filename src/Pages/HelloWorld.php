<?php

declare(strict_types=1);

namespace Src\Pages;

use Src\Component;
use PhpTui\Term\Event;
use PhpTui\Tui\Extension\Core\Widget\BlockWidget;
use PhpTui\Tui\Extension\Core\Widget\ParagraphWidget;
use PhpTui\Tui\Text\Title;
use PhpTui\Tui\Widget\Borders;
use PhpTui\Tui\Widget\Widget;

final class HelloWorld implements Component
{
    public function build(): Widget
    {
        return BlockWidget::default()
            ->borders(Borders::ALL)
            ->titles(Title::fromString('Foo Bar'))
            ->widget(
                ParagraphWidget::fromString('Hello, World!')
            )
        ;
    }

    public function handle(Event $event): void
    {
    }
}