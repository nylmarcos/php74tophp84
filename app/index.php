<?php
$phpVersion = PHP_VERSION;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratório PHP - <?php echo $phpVersion; ?></title>
    <style>
        body { font-family: sans-serif; line-height: 1.6; max-width: 800px; margin: 0 auto; padding: 20px; }
        h1 { border-bottom: 2px solid #ccc; padding-bottom: 10px; }
        .version { background: #007bff; color: white; padding: 5px 10px; border-radius: 5px; }
        ul { list-style: none; padding: 0; }
        li { margin-bottom: 10px; }
        a { text-decoration: none; color: #007bff; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Laboratório de Estudos PHP</h1>
    <p>Você está acessando o ambiente com <span class="version">PHP <?php echo $phpVersion; ?></span></p>

    <h2>Exemplos de Comparação:</h2>
    <ul>
        <li><a href="/examples/01-typed-properties.php">1. Typed Properties</a></li>
        <li><a href="/examples/02-constructor-promotion.php">2. Constructor Property Promotion</a></li>
        <li><a href="/examples/03-match-expression.php">3. Match Expression</a></li>
        <li><a href="/examples/04-nullsafe-operator.php">4. Nullsafe Operator</a></li>
        <li><a href="/examples/05-named-arguments.php">5. Named Arguments</a></li>
        <li><a href="/examples/06-union-types.php">6. Union Types</a></li>
        <li><a href="/examples/07-attributes.php">7. Attributes</a></li>
        <li><a href="/examples/08-enums.php">8. Enums</a></li>
        <li><a href="/examples/09-readonly-properties.php">9. Readonly Properties</a></li>
        <li><a href="/examples/10-readonly-classes.php">10. Readonly Classes</a></li>
        <li><a href="/examples/11-fibers.php">11. Fibers</a></li>
        <li><a href="/examples/12-first-class-callable.php">12. First Class Callable Syntax</a></li>
        <li><a href="/examples/13-dynamic-properties.php">13. Dynamic Properties Deprecated</a></li>
        <li><a href="/examples/14-type-comparisons.php">14. Mudanças de comparação de tipos</a></li>
        <li><a href="/examples/15-php84-features.php">15. Novidades do PHP 8.4</a></li>
    </ul>
</body>
</html>
