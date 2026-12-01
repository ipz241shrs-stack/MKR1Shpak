<?php

interface Visitor {
    public function visitElementNode(LightElementNode $node): void;
    public function visitTextNode(LightTextNode $node): void;
}

class ElementCounterVisitor implements Visitor {
    private int $elementCount = 0;
    private int $textNodeCount = 0;
    private int $totalTextLength = 0;

    public function visitElementNode(LightElementNode $node): void {
        $this->elementCount++;
    }

    public function visitTextNode(LightTextNode $node): void {
        $this->textNodeCount++;
        $this->totalTextLength += mb_strlen(trim($node->renderInner()));
    }

    public function getReport(): string {
        return "Усього HTML-тегів (вузлів): <strong>{$this->elementCount}</strong><br>" .
            "Усього текстових блоків: <strong>{$this->textNodeCount}</strong><br>" .
            "Загальна кількість символів тексту: <strong>{$this->totalTextLength}</strong>";
    }
}