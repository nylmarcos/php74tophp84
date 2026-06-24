<?php
echo "<h1>3. Match Expression</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Match expression gera Parse Error no PHP 7.4. Usando eval() para demonstrar o erro.</div>";
    try {
        eval('$result = match(1) { 1 => "Um", default => "Outro" };');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado no PHP 7:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    $statusCode = 200;

    echo "<h3>Usando Switch (PHP 7/8)</h3>";
    $messageSwitch = '';
    switch ($statusCode) {
        case 200:
        case 300:
            $messageSwitch = 'Sucesso ou Redirecionamento';
            break; // não esquecer do break
        case 400:
            $messageSwitch = 'Erro do cliente';
            break;
        case 500:
            $messageSwitch = 'Erro do servidor';
            break;
        default:
            $messageSwitch = 'Desconhecido';
    }
    echo "Resultado Switch: $messageSwitch<br>";

    echo "<h3>Usando Match (PHP 8+)</h3>";
    $messageMatch = match ($statusCode) {
        200, 300 => 'Sucesso ou Redirecionamento',
        400 => 'Erro do cliente',
        500 => 'Erro do servidor',
        default => 'Desconhecido',
    };
    echo "Resultado Match: $messageMatch<br>";

    echo "<h3>Diferenças:</h3>
    <ul>
        <li><strong>Comparação Estrita:</strong> Switch usa `==` (1 == '1' é true). Match usa `===` (1 === '1' é false).</li>
        <li><strong>Retorno de Valor:</strong> Match retorna o valor avaliado diretamente, evitando variáveis temporárias e problemas de escopo.</li>
        <li><strong>Legibilidade e Segurança:</strong> Match não precisa de `break`, o que previne bugs comuns de fallthrough acidental.</li>
    </ul>";
    
    echo "<h4>Demonstrando Comparação Estrita no Match:</h4>";
    try {
        $val = match('200') {
            200 => 'Inteiro',
            '200' => 'String'
        };
        echo "Match de '200' (string) com cases int 200 e string '200': Retornou -> <b>$val</b><br>";
    } catch (\UnhandledMatchError $e) {
        echo "Erro: " . $e->getMessage();
    }
}
