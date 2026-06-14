<?php

abstract class LightNode {
    public function __construct() {
        $this->onCreated();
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
        return $html;
    }
}