<?php

interface DocumentIterator {
    public function hasNext(): bool;
    public function next(): LightNode;
}

class DepthFirstIterator implements DocumentIterator {
    private array $stack = [];

    public function __construct(LightNode $root) {
        $this->stack[] = $root;
    }

    public function hasNext(): bool {
        return !empty($this->stack);
    }

    public function next(): LightNode {
        /** @var LightNode $currentNode */
        $currentNode = array_pop($this->stack);

        if ($currentNode instanceof LightElementNode) {
            $children = $currentNode->getChildren();
            for ($i = count($children) - 1; $i >= 0; $i--) {
                $this->stack[] = $children[$i];
            }
        }

        return $currentNode;
    }
}

class BreadthFirstIterator implements DocumentIterator {
    private array $queue = [];

    public function __construct(LightNode $root) {
        $this->queue[] = $root;
    }

    public function hasNext(): bool {
        return !empty($this->queue);
    }

    public function next(): LightNode {
        /** @var LightNode $currentNode */
        $currentNode = array_shift($this->queue);

        if ($currentNode instanceof LightElementNode) {
            foreach ($currentNode->getChildren() as $child) {
                $this->queue[] = $child;
            }
        }

        return $currentNode;
    }
}