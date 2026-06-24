<?php
echo "<h1>10. Readonly Classes</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.2.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Readonly Classes geram Parse Error em versões anteriores a 8.2. Usando eval().</div>";
    try {
        eval('readonly class Test {}');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    // Ao definir a classe como readonly, TODAS as propriedades nela se tornam readonly automaticamente.
    // Propriedades não tipadas não são permitidas.
    // Propriedades dinâmicas não são permitidas.
    readonly class UserDTO {
        public function __construct(
            public string $username,
            public string $email
        ) {}
    }

    $dto = new UserDTO("pedro", "pedro@exemplo.com");

    echo "DTO criado com sucesso: {$dto->username} - {$dto->email}<br><br>";

    echo "<h4>Tentando alterar uma propriedade do DTO:</h4>";
    try {
        $dto->username = "joao";
    } catch (\Error $e) {
        echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
    }

    echo "<h3>Uso em DTOs (Data Transfer Objects):</h3>
    <p>Readonly classes são perfeitas para DTOs e Command/Query Objects onde os dados viajam entre camadas e não devem sofrer mutações no caminho, garantindo previsibilidade.</p>";
}
