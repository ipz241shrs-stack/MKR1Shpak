<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';
require_once 'DocumentIterator.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 10px;'>🌳 Демонстрація роботи патерну Ітератор (DFS та BFS)</h2>";

$container = new LightElementNode('div', 'block', 'paired', ['news-card']);

$header = new LightElementNode('h3', 'block', 'paired', ['news-title']);
$header->addChild(new LightTextNode("Заголовок новини"));
$container->addChild($header);

$paragraph = new LightElementNode('p', 'block', 'paired', ['news-text']);
$paragraph->addChild(new LightTextNode("Текст статті. "));
$strongText = new LightElementNode('strong', 'inline', 'paired', ['highlight']);
$strongText->addChild(new LightTextNode("Важливо!"));
$paragraph->addChild($strongText);
$container->addChild($paragraph);

echo "<h3>1. Обхід у глибину (Depth-First Search - DFS):</h3>";
echo "<p style='color: #7f8c8d; font-size: 0.9em;'>Алгоритм спускається максимально глибоко по гілці (через стек), перш ніж перейти до сусідніх елементів.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; white-space: pre-wrap;'>";
$dfs = new DepthFirstIterator($container);
while ($dfs->hasNext()) {
    $node = $dfs->next();
    if ($node instanceof LightElementNode) {
        echo "[Елемент] Вузол структури\n";
    } else if ($node instanceof LightTextNode) {
        echo "  └─ [Текст]: \"" . $node->renderInner() . "\"\n";
    }
}
echo "</pre>";

echo "<br><hr style='border: 0; border-top: 1px solid #ddd;'><br>";

echo "<h3>2. Обхід у ширину (Breadth-First Search - BFS):</h3>";
echo "<p style='color: #7f8c8d; font-size: 0.9em;'>Алгоритм обходить елементи по рівнях (через чергу): спочатку всі елементи верхнього рівня, потім вкладені.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; white-space: pre-wrap;'>";
$bfs = new BreadthFirstIterator($container);
while ($bfs->hasNext()) {
    $node = $bfs->next();
    if ($node instanceof LightElementNode) {
        echo "[Елемент] Рівневий обхід\n";
    } else if ($node instanceof LightTextNode) {
        echo "  └─ [Текст]: \"" . $node->renderInner() . "\"\n";
    }
}
echo "</pre>";

echo "</div>";