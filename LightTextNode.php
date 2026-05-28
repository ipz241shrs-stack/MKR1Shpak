<?php
require_once 'LightNode.php';

class LightTextNode extends LightNode {
    public function __construct(private string $text) {
        parent::__construct();
    }

    protected function onBeforeRender(): void {
        $this->text = trim($this->text);
    }

    public function renderInner(): string {
        return htmlspecialchars($this->text);
    }

    protected function doRenderOuter(): string {
        return $this->renderInner();
    }
    public function accept(Visitor $visitor): void {
        $visitor->visitTextNode($this);
    }
}