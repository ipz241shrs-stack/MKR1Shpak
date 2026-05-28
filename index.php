<?php
require_once 'LightElementNode.php';
require_once 'LightTextNode.php';

echo "<div style='max-width: 800px; margin: 20px auto; font-family: sans-serif; padding: 20px; background: #fafafa; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05);'>";
echo "<h2 style='color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px;'>🌳 Демонстрація роботи патерну Template Method (Lifecycle Hooks)</h2>";

$container = new LightElementNode('div', 'block', 'paired', ['news-card']);

$header = new LightElementNode('h3', 'block', 'paired', ['news-title']);
$header->addChild(new LightTextNode("Важлива подія в IT сфері"));
$container->addChild($header);

$image = new LightElementNode('img', 'block', 'single', ['news-preview']);
$container->addChild($image);

$paragraph = new LightElementNode('p', 'block', 'paired', ['news-text']);
$paragraph->addChild(new LightTextNode("Сьогодні було анонсовано нову версію LightHTML. Вона підтримує "));

$strongText = new LightElementNode('strong', 'inline', 'paired', ['highlight']);
$strongText->addChild(new LightTextNode("патерн Компонувальник"));
$paragraph->addChild($strongText);

$paragraph->addChild(new LightTextNode(" на повну потужність!"));
$container->addChild($paragraph);

echo "<h3>Демонстрація згенерованого коду з хуками (Template Method):</h3>";
echo "<p style='color: #7f8c8d;'>Зверніть увагу на автоматичні HTML-коментарі та доданий клас 'lhtml-element', які згенеровані через хуки життєвого циклу.</p>";
echo "<pre style='background: #2d3748; color: #a0aec0; padding: 15px; border-radius: 6px; white-space: pre-wrap;'>" . htmlspecialchars($container->renderOuter()) . "</pre>";

echo "</div>";