<?php
echo "<h1>1. Typed Properties</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

class UserPHP7 {
    // PHP 7 style
    private $name;

    public function setName($name) {
        $this->name = $name;
    }
    public function getName() {
        return $this->name;
    }
}

class UserPHP8 {
    // PHP 8+ style (Typed Properties, available since 7.4 actually, but we compare typical 7 code vs 8 strictness)
    private string $name;

    public function setName(string $name) {
        $this->name = $name;
    }
    public function getName(): string {
        return $this->name;
    }
}

echo "<h2>PHP 7 Style (Sem tipo explícito):</h2>";
$u7 = new UserPHP7();
$u7->setName(123); // Aceita número
echo "Nome definido como 123 (int). O tipo armazenado é: " . gettype($u7->getName()) . "<br>";

echo "<h2>PHP 8 Style (Com tipo explícito):</h2>";
$u8 = new UserPHP8();
try {
    $u8->setName("Pedro");
    echo "Nome definido como string com sucesso: {$u8->getName()}<br>";

    echo "<br>Tentando definir com Array...<br>";
    // Isso vai gerar TypeError em runtime nas versões mais recentes/rígidas,
    // embora int possa ser convertido dependendo do strict_types.
    $u8->setName([]); 
} catch (TypeError $e) {
    echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
}

echo "<h3>Vantagens:</h3>
<ul>
    <li>Código mais seguro e previsível.</li>
    <li>IDE autocomplete funciona muito melhor.</li>
    <li>Menos verificações manuais com is_string(), is_int(), etc.</li>
</ul>";

echo "<h3>Riscos de Migração:</h3>
<ul>
    <li>Em sistemas legados, valores do banco ou de APIs que antes passavam silenciosamente (ex: null onde era esperado string) agora vão disparar Fatal Errors / TypeErrors.</li>
    <li>Se você inicializar a classe e ler a propriedade antes de setá-la, no PHP 8 você terá um erro de 'Typed property must not be accessed before initialization', enquanto no PHP 7 retornaria null.</li>
</ul>";
