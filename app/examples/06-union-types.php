<?php
echo "<h1>6. Union Types</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Union Types geram Parse Error no PHP 7.4. Usando eval().</div>";
    try {
        eval('function test(string|int $var) {}');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado no PHP 7:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    class Product {
        // Aceita string ou inteiro
        private string|int $id;

        public function setId(string|int $id): void {
            $this->id = $id;
        }

        public function getId(): string|int {
            return $this->id;
        }
    }

    $product = new Product();
    
    echo "<h3>Passando Integer:</h3>";
    $product->setId(12345);
    echo "ID: " . $product->getId() . " (" . gettype($product->getId()) . ")<br>";

    echo "<h3>Passando String:</h3>";
    $product->setId("PROD-999");
    echo "ID: " . $product->getId() . " (" . gettype($product->getId()) . ")<br>";

    echo "<h3>Cenário de Erro (Passando Array):</h3>";
    try {
        $product->setId([]);
    } catch (TypeError $e) {
        echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
    }

    echo "<h3>Benefícios:</h3>
    <ul>
        <li>Elimina a necessidade de anotações PHPDoc `@param string|int` que não eram validadas em runtime.</li>
        <li>Útil em APIs onde um ID pode vir numérico ou como UUID (string).</li>
        <li>Aumenta a precisão do analisador estático (PHPStan/Psalm).</li>
    </ul>";
}
