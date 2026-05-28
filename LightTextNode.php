<?php
require_once 'LightNode.php';

class LightTextNode extends LightNode {
    public function __construct(private string $text) {
        parent::__construct();
    }

    protected function onBeforeRender(): void {
        // Хук перед рендерингом тексту (наприклад, валідація або тріммінг)
        $this->text = trim($this->text);
    }

    public function renderInner(): string {
        return htmlspecialchars($this->text);
    }

    protected function doRenderOuter(): string {
        return $this->renderInner();
    }
}