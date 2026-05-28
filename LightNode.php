<?php

abstract class LightNode {
    // Конструктор тепер викликає хук створення
    public function __construct() {
        $this->onCreated();
    }

    // Хуки життєвого циклу (за замовчуванням порожні, підкласи перевизначають їх)
    protected function onCreated(): void {}
    protected function onBeforeRender(): void {}
    protected function onAfterRender(string &$html): void {}

    // Абстрактний метод, який специфічний для кожного типу вузла
    abstract public function renderInner(): string;
    abstract protected function doRenderOuter(): string;

    // Шаблонний метод: задає чіткий скелет алгоритму рендерингу
    final public function renderOuter(): string {
        $this->onBeforeRender();

        $html = $this->doRenderOuter();

        $this->onAfterRender($html);
        return $html;
    }
}