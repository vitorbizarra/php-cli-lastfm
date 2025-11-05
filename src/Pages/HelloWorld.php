<?php

declare(strict_types = 1);

namespace Src\Pages;

use PhpTui\Term\Event;
use PhpTui\Tui\Extension\Core\Widget\{BlockWidget, ParagraphWidget};
use PhpTui\Tui\Text\Title;
use PhpTui\Tui\Widget\{Borders, Widget};
use Src\Component;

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
