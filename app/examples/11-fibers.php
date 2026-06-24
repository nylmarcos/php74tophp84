<?php
echo "<h1>11. Fibers</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.1.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Fibers (introduzidas no PHP 8.1) causarão Fatal Error em versões anteriores.</div>";
} else {
    echo "<h3>Exemplo de Fiber (Concorrência Cooperativa):</h3>";
    
    $fiber = new Fiber(function (): void {
        echo "Dentro da Fiber: Iniciando trabalho...<br>";
        
        // Pausa a execução desta Fiber e devolve o controle pro programa principal
        Fiber::suspend('dados parciais');
        
        echo "Dentro da Fiber: Retomando e finalizando...<br>";
    });

    echo "Programa principal: Iniciando a Fiber...<br>";
    $value = $fiber->start();
    
    echo "Programa principal: Fiber suspensa. Retornou o valor -> <b>$value</b><br>";
    
    echo "Programa principal: Fazendo outras coisas no meio tempo...<br>";
    
    echo "Programa principal: Retomando a Fiber...<br>";
    $fiber->resume();
    
    echo "Programa principal: Fim.<br>";

    echo "<h3>O que são:</h3>
    <p>Fibers são blocos de execução pausam e retomam (corrotinas completas). Ao contrário de Generators, as Fibers podem ser pausadas a partir de qualquer ponto profundo da pilha de chamadas (call stack).</p>

    <h3>Quando usar / Relação com concorrência:</h3>
    <ul>
        <li>Você quase nunca usará `new Fiber` diretamente em código de aplicação comum.</li>
        <li>Elas são o bloco fundamental para frameworks assíncronos (como ReactPHP, Amp e Swoole) construírem concorrência I/O não-bloqueante no PHP.</li>
        <li>Com elas, o framework pode suspender a fiber enquanto espera o banco de dados responder, e rodar outra fiber que atende outro usuário.</li>
    </ul>";
}
