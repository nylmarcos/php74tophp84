<?php
echo "<h1>12. First Class Callable Syntax</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.1.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>First Class Callable gera Parse Error no PHP 7. Usando eval().</div>";
    try {
        eval('$func = strlen(...);');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    class StringUtils {
        public function makeUpper(string $str): string {
            return strtoupper($str);
        }
    }

    $utils = new StringUtils();

    echo "<h3>Antes (PHP 7):</h3>";
    // Tinha que passar um array para referenciar um método do objeto
    $callableOld = [$utils, 'makeUpper'];
    echo "Via Array Callable: " . $callableOld('ola mundo') . "<br>";

    echo "<h3>Depois (PHP 8.1+):</h3>";
    // Usa `...` nativamente
    $callableNew = $utils->makeUpper(...);
    echo "Via First Class Callable: " . $callableNew('ola mundo') . "<br>";
    
    // Funções nativas também
    $len = strlen(...);
    echo "Tamanho de 'teste': " . $len('teste') . "<br>";

    echo "<h3>Vantagens:</h3>
    <p>A nova sintaxe permite que a análise estática e a IDE reconheçam instantaneamente que o método `makeUpper` está sendo referenciado, garantindo que ele existe e mantendo renomeações automáticas seguras (refactoring).</p>";
}
