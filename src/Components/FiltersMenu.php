<?php

declare(strict_types = 1);

namespace Src\Components;

use PhpTui\Term\Event\CodedKeyEvent;
use PhpTui\Term\{Event, KeyCode};
use PhpTui\Tui\Color\AnsiColor;
use PhpTui\Tui\Extension\Core\Widget\{BlockWidget, GridWidget, ParagraphWidget};
use PhpTui\Tui\Layout\Constraint;
use PhpTui\Tui\Style\Style;
use PhpTui\Tui\Text\Title;
use PhpTui\Tui\Widget\{Borders, Direction, Widget};
use Src\Components\Contracts\Component;

final class FiltersMenu implements Component
{
    private int $selected = 0;

    private TypeSelect $typeSelect;

    public function __construct()
    {
        $this->typeSelect = new TypeSelect();
    }

    public function build(): Widget
    {
        return GridWidget::default()
            ->direction(Direction::Vertical)
            ->constraints(
                Constraint::percentage(50),
                Constraint::percentage(50),
            )
            ->widgets(
                BlockWidget::default()
                    ->titles(Title::fromString("Filter"))
                    ->borders(Borders::ALL)
                    ->borderStyle(
                        $this->selected === 0
                            ? Style::default()->fg(AnsiColor::Blue)
                            : Style::default()
                    )
                    ->widget(
                        $this->typeSelect->build()
                    ),
                BlockWidget::default()
                    ->titles(Title::fromString("Period"))
                    ->borders(Borders::ALL)
                    ->borderStyle(
                        $this->selected === 1
                            ? Style::default()->fg(AnsiColor::Blue)
                            : Style::default()
                    )
                    ->widget(ParagraphWidget::fromString("Foo Bar"))
            );
    }

    public function handle(Event $event): void
    {
        if ($event instanceof CodedKeyEvent) {
            if ($event->code === KeyCode::Tab || $event->code === KeyCode::BackTab) {
                $this->selected = $this->switchTab();
            }
        }

        $this->focusedComponent()->handle($event);
    }

    private function focusedComponent(): Component
    {
        return $this->typeSelect;
    }

    private function switchTab(): int
    {
        return $this->selected ? 0 : 1;
    }
}
