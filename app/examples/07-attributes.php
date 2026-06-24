<?php
echo "<h1>7. Attributes</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

// No PHP 7 as hashtags são tratadas como comentários em uma linha, então #[Route] era literalmente um comentário
// Mas se tentarmos usar Reflection pra ler isso no PHP 7, não vai funcionar como Attribute.

class Route7 {
    /**
     * @Route("/users")
     */
    public function index() {}
}

echo "<h3>Antes (PHP 7 Annotations via PHPDoc):</h3>";
$reflection7 = new ReflectionMethod('Route7', 'index');
$docComment = $reflection7->getDocComment();
echo "<pre>" . htmlspecialchars($docComment) . "</pre>";
echo "<p>Em PHP 7, frameworks como Symfony e Doctrine usavam bibliotecas pesadas de parsing (doctrine/annotations) para ler os blocos de comentários usando Regex, o que era mais lento e não nativo.</p>";

if (version_compare(PHP_VERSION, '8.0.0') >= 0) {
    #[Attribute]
    class Route {
        public function __construct(public string $path) {}
    }

    class Route8 {
        #[Route('/users')]
        public function index() {}
    }

    echo "<h3>Depois (PHP 8 Attributes):</h3>";
    $reflection8 = new ReflectionMethod('Route8', 'index');
    $attributes = $reflection8->getAttributes();
    
    echo "Encontrou " . count($attributes) . " atributo(s) na função index().<br>";
    foreach ($attributes as $attribute) {
        $instance = $attribute->newInstance();
        echo "Atributo resolvido: Path = <b>{$instance->path}</b><br>";
    }

    echo "<h3>Impacto em Frameworks:</h3>
    <ul>
        <li>Parsing muito mais rápido (compilado nativamente pelo PHP).</li>
        <li>Syntax highlight perfeito na IDE.</li>
        <li>Não dependemos mais de comentários (PHPDoc) que podem ser minificados acidentalmente por opcache settings (opcache.save_comments=0).</li>
    </ul>";
}
