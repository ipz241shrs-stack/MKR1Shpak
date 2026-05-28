<?php
require_once 'LightNode.php';

class LightElementNode extends LightNode {
    /** @var LightNode[] */
    private array $children = [];

    public function __construct(
        private string $tagName,
        private string $displayType,
        private string $closingType,
        private array $cssClasses = []
    ) {
        parent::__construct();
    }

    protected function onCreated(): void {
    }

    protected function onBeforeRender(): void {
        if (!in_array('lhtml-element', $this->cssClasses)) {
            $this->cssClasses[] = 'lhtml-element';
        }
    }

    protected function onAfterRender(string &$html): void {
        $html = "\n" . $html . "\n";
    }

    public function addChild(LightNode $node): void {
        $this->children[] = $node;
    }
    public function removeChildNode(LightNode $node): void {
        foreach ($this->children as $key => $child) {
            if ($child === $node) {
                unset($this->children[$key]);
                $this->children = array_values($this->children);
                break;
            }
        }
    }
    public function getChildrenCount(): int {
        return count($this->children);
    }

    public function getChildren(): array {
        return $this->children;
    }

    public function renderInner(): string {
        $html = "";
        foreach ($this->children as $child) {
            $html .= $child->renderOuter();
        }
        return $html;
    }

    protected function doRenderOuter(): string {
        $classString = !empty($this->cssClasses) ? ' class="' . implode(' ', $this->cssClasses) . '"' : '';
        $styleString = ' style="display: ' . ($this->displayType === 'block' ? 'block' : 'inline') . ';"';

        if ($this->closingType === 'single') {
            return "<{$this->tagName}{$classString}{$styleString} />";
        }

        return "<{$this->tagName}{$classString}{$styleString}>" .
            $this->renderInner() .
            "</{$this->tagName}>";
    }
    public function accept(Visitor $visitor): void {
        $visitor->visitElementNode($this);
        foreach ($this->children as $child) {
            $child->accept($visitor);
        }
    }
}