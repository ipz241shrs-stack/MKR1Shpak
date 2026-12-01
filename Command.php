<?php

interface Command {
    public function execute(): void;
    public function undo(): void;
}

class AppendChildCommand implements Command {
    public function __construct(
        private LightElementNode $parent,
        private LightNode $child
    ) {}

    public function execute(): void {
        $this->parent->addChild($this->child);
    }

    public function undo(): void {
        $this->parent->removeChildNode($this->child);
    }
}

class CommandHistory {
    private array $history = [];

    public function executeCommand(Command $command): void {
        $command->execute();
        $this->history[] = $command;
    }

    public function undo(): bool {
        if (empty($this->history)) {
            return false;
        }
        /** @var Command $command */
        $command = array_pop($this->history);
        $command->undo();
        return true;
    }
}