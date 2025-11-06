<?php

declare(strict_types = 1);

namespace Src\Components;

use PhpTui\Term\Event\CodedKeyEvent;
use PhpTui\Term\{Event, KeyCode};
use PhpTui\Tui\Extension\Core\Widget\List\{ListItem, ListState};
use PhpTui\Tui\Extension\Core\Widget\ListWidget;
use PhpTui\Tui\Widget\Widget;
use Src\Components\Contracts\Component;

final class TypeSelect implements Component
{
    protected const array TYPES = [
        'Top Albums',
        'Top Artists',
        'TopTracks',
    ];

    private int $selected = 0;

    private ListState $listState;

    public function __construct()
    {
        $this->listState = new ListState(selected: $this->selected);
    }

    public function build(): Widget
    {
        return ListWidget::default()
            ->highlightSymbol('> ')
            ->state($this->listState)
            ->items(
                ...array_map(
                    fn (string $type): ListItem => ListItem::fromString($type),
                    self::TYPES,
                )
            );
    }

    public function handle(Event $event): void
    {
        if ($event instanceof CodedKeyEvent) {
            if ($event->code === KeyCode::Up) {
                $this->selected = max(0, $this->selected - 1);
                $this->listState->selected = $this->selected;

                return;
            }

            if ($event->code === KeyCode::Down) {
                $this->selected = min(count(self::TYPES) - 1, $this->selected + 1);
                $this->listState->selected = $this->selected;

                return;
            }
        }
    }
}
