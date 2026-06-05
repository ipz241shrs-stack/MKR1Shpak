<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';
require_once 'NodeState.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #f39c12; padding-bottom: 10px;'>⚙️ Демонстрація роботи патерну Стан (State)</h2>";

$button = new LightElementNode('button', 'inline', 'paired', ['btn-submit']);
$button->addChild(new LightTextNode("Натисни мене"));

echo "<h3>1. Елемент у стані VisibleState (За замовчуванням):</h3>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($button->renderOuter()) . "</pre>";
echo "Візуально: " . $button->renderOuter() . "<br><br>";

echo "<hr style='border: 0; border-top: 1px solid #ddd;'>";

$button->setState(new ReadOnlyState());

echo "<h3>2. Той самий елемент після переключення в ReadOnlyState:</h3>";
echo "<p style='color: #7f8c8d; font-size: 0.9em;'>Зверніть увагу на автоматичне додавання інлайн-стилів прозорості через об'єкт стану.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($button->renderOuter()) . "</pre>";
echo "Візуально (напівпрозора кнопка): " . $button->renderOuter() . "<br><br>";

echo "<hr style='border: 0; border-top: 1px solid #ddd;'>";

$button->setState(new HiddenState());

echo "<h3>3. Тот самий елемент у стані HiddenState:</h3>";
echo "<p style='color: #e67e22; font-size: 0.9em;'>Стиль відображення автоматично змінився на display: none.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 10px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($button->renderOuter()) . "</pre>";
echo "Візуально (тут нічого немає, бо елемент сховано): " . $button->renderOuter();

echo "</div>";