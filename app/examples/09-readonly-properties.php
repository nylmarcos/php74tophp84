<?php
echo "<h1>9. Readonly Properties</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.1.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Readonly properties geram Parse Error no PHP 7.4. Usando eval().</div>";
    try {
        eval('class Test { public readonly string $a; }');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    class Config {
        // A propriedade só pode ser escrita uma única vez, dentro do seu escopo (ex: construtor).
        public readonly string $apiUrl;

        public function __construct(string $apiUrl) {
            $this->apiUrl = $apiUrl;
        }
    }

    $config = new Config("https://api.exemplo.com");

    echo "Propriedade readonly instanciada com sucesso: <b>{$config->apiUrl}</b><br><br>";

    echo "<h4>Tentando alterar a propriedade readonly de fora:</h4>";
    try {
        $config->apiUrl = "https://hack.com";
    } catch (\Error $e) {
        echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
    }

    echo "<h3>Quando utilizar:</h3>
    <ul>
        <li>Para objetos imutáveis (Value Objects).</li>
        <li>Em propriedades que não devem ser modificadas após a inicialização, substituindo a necessidade de getters (private property + public getter) apenas para proteger a escrita. Com readonly, você pode deixar a propriedade `public` pois o PHP garante que ninguém a sobrescreverá.</li>
    </ul>";
}
