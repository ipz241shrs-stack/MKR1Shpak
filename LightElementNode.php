<?php
require_once 'LightNode.php';

class LightElementNode extends LightNode {
    /** @var LightNode[] */
    private array $children = [];

    // Зберігаємо старий конструктор, але обов'явково викликаємо parent::__construct()
    public function __construct(
        private string $tagName,
        private string $displayType,
        private string $closingType,
        private array $cssClasses = []
    ) {
        parent::__construct();
    }

    // Реалізуємо хуки життєвого циклу
    protected function onCreated(): void {
        // Можна логувати або ініціалізувати додаткові параметри
    }

    protected function onBeforeRender(): void {
        // Наприклад, автоматично додаємо технічний клас перед рендерингом
        if (!in_array('lhtml-element', $this->cssClasses)) {
            $this->cssClasses[] = 'lhtml-element';
        }
    }

    protected function onAfterRender(string &$html): void {
        // Можна модифікувати вже згенерований HTML (наприклад, додати коментар)
        $html = "\n" . $html . "\n";
    }

    public function addChild(LightNode $node): void {
        $this->children[] = $node;
    }

    public function getChildrenCount(): int {
        return count($this->children);
    }

    // Доступ до дітей (знадобиться для майбутніх патернів)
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

    // Метод, який викликається всередині шаблонного методу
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
}