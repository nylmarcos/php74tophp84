<?php
echo "<h1>5. Named Arguments</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Named arguments geram Parse Error no PHP 7.4. Usando eval() para demonstrar o erro.</div>";
    try {
        eval('str_contains(haystack: "abc", needle: "b");');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado no PHP 7:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    function createUser(string $name, bool $active = false, int $age = 18, string $role = 'user'): string {
        return "Criado: $name, Ativo: " . ($active ? 'Sim' : 'Não') . ", Idade: $age, Role: $role";
    }

    echo "<h3>Parâmetros Posicionais (Obrigatório em PHP 7 para pular opcionais):</h3>";
    // Se quiséssemos mudar apenas o role para 'admin', tínhamos que passar os defaults de active e age.
    echo createUser("João", false, 18, "admin") . "<br>";

    echo "<h3>Named Arguments (PHP 8+):</h3>";
    // Podemos omitir parâmetros com valor default e passar na ordem que quisermos.
    echo createUser(
        role: "admin",
        name: "Pedro",
        active: true
    ) . "<br>";

    echo "<h3>Exemplo com funções nativas (setcookie):</h3>";
    echo "Antes: <code>setcookie('name', 'value', 0, '', '', true, true);</code><br>";
    echo "Depois: <code>setcookie(name: 'name', value: 'value', secure: true, httponly: true);</code><br>";

    echo "<h3>Benefícios:</h3>
    <ul>
        <li>Código autodocumentado (lendo a chamada você sabe o que cada parâmetro faz).</li>
        <li>Evita passar múltiplos nulls ou booleanos cegos (`false, true, null`).</li>
        <li>Permite ignorar valores padrão intermediários.</li>
    </ul>";
}
