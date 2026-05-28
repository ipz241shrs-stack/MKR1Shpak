<?php
require_once 'NodeState.php';

abstract class LightNode {
    protected NodeState $state;

    public function __construct() {
        $this->state = new VisibleState();
        $this->onCreated();
    }

    public function setState(NodeState $state): void {
        $this->state = $state;
    }

    protected function onCreated(): void {}
    protected function onBeforeRender(): void {}
    protected function onAfterRender(string &$html): void {}

    abstract public function renderInner(): string;
    abstract protected function doRenderOuter(): string;

    final public function renderOuter(): string {
        $this->onBeforeRender();

        $html = $this->doRenderOuter();

        $this->onAfterRender($html);

        return $this->state->renderModifier($html);
    }
    abstract public function accept(Visitor $visitor): void;
}