<?php

interface NodeState {
    public function renderModifier(string $html): string;
}

class VisibleState implements NodeState {
    public function renderModifier(string $html): string {
        return $html;
    }
}

class HiddenState implements NodeState {
    public function renderModifier(string $html): string {
        return preg_replace('/style="display: (block|inline);/', 'style="display: none;', $html);
    }
}

class ReadOnlyState implements NodeState {
    public function renderModifier(string $html): string {
        return preg_replace('/style="/', 'style="opacity: 0.5; pointer-events: none; ', $html);
    }
}