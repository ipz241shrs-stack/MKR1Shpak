<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';
require_once 'Command.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #e74c3c; padding-bottom: 10px;'>🧱 Демонстрація роботи патерну Команда (Command + Undo)</h2>";

$container = new LightElementNode('div', 'block', 'paired', ['news-card']);
$history = new CommandHistory();

echo "<h3>1. Початковий стан (порожній контейнер):</h3>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

$header = new LightElementNode('h3', 'block', 'paired', ['news-title']);
$header->addChild(new LightTextNode("Динамічний заголовок"));

$paragraph = new LightElementNode('p', 'block', 'paired', ['news-text']);
$paragraph->addChild(new LightTextNode("Цей текст додано через об'єкт Команди."));

// Виконуємо команди
$cmd1 = new AppendChildCommand($container, $header);
$cmd2 = new AppendChildCommand($container, $paragraph);

$history->executeCommand($cmd1);
$history->executeCommand($cmd2);

echo "<h3>2. Стан після виконання двох команд (AppendChild):</h3>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

$history->undo();

echo "<h3>3. Стан після застосування першого UNDO (відкат останньої команди):</h3>";
echo "<p style='color: #e74c3c; font-size: 0.9em;'>Параграф успішно видалився з дерева, залишився тільки заголовок.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

$history->undo();

echo "<h3>4. Стан після другого UNDO (повний відкат до нуля):</h3>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

echo "</div>";