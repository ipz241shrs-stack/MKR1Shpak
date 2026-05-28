<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';
require_once 'Visitor.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #9b59b6; padding-bottom: 10px;'>📊 Демонстрація роботи патерну Відвідувач (Visitor)</h2>";

$container = new LightElementNode('div', 'block', 'paired', ['news-card']);

$header = new LightElementNode('h3', 'block', 'paired', ['news-title']);
$header->addChild(new LightTextNode("Світ ООП та патернів"));
$container->addChild($header);

$paragraph = new LightElementNode('p', 'block', 'paired', ['news-text']);
$paragraph->addChild(new LightTextNode("Ми успішно реалізували 5 різних шаблонів проектування."));
$container->addChild($paragraph);

echo "<h3>1. Візуальний вигляд структури:</h3>";
echo "<div style='border: 1px solid #ccc; padding: 15px; background: #fff; border-radius: 6px;'>";
echo $container->renderOuter();
echo "</div>";

$counterVisitor = new ElementCounterVisitor();

$container->accept($counterVisitor);

echo "<h3>2. Звіт патерну Visitor (Аналітика структури без зміни самих класів):</h3>";
echo "<div style='background: #eef2f7; padding: 15px; border-radius: 6px; border-left: 5px solid #9b59b6; line-height: 1.6;'>";
echo $counterVisitor->getReport();
echo "</div>";

echo "</div>";