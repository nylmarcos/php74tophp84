<?php
echo "<h1>8. Enums</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.1.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Enums (introduzidos no PHP 8.1) geram Parse Error em versões anteriores. Usando eval().</div>";
    try {
        eval('enum Status { case ACTIVE; }');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado:</strong> " . $e->getMessage() . "<br>";
    }
    
    echo "<h3>PHP 7 Style (Constantes de Classe):</h3>";
    class StatusLegacy {
        const ACTIVE = 'active';
        const INACTIVE = 'inactive';
    }
    echo "StatusLegacy::ACTIVE = " . StatusLegacy::ACTIVE . "<br>";
    echo "<p>O problema dessa abordagem é que qualquer string 'active' ou 'inactive' é aceita, e funções não podem exigir um 'StatusLegacy' restrito (pois na verdade é só string).</p>";

} else {
    // PHP 8.1+ Enums
    enum Status: string {
        case ACTIVE = 'active';
        case INACTIVE = 'inactive';
        case PENDING = 'pending';

        public function label(): string {
            return match($this) {
                self::ACTIVE => 'Ativo',
                self::INACTIVE => 'Inativo',
                self::PENDING => 'Pendente'
            };
        }
    }

    class User {
        public function __construct(
            public string $name,
            public Status $status
        ) {}
    }

    echo "<h3>Com Enums (PHP 8.1+):</h3>";
    
    $user = new User("Carlos", Status::ACTIVE);
    
    echo "Usuário: {$user->name} | Status Valor Real: {$user->status->value} | Label Customizada: {$user->status->label()}<br>";

    echo "<h4>Tentando passar um status inválido:</h4>";
    try {
        // Isso falha no analisador estático e em runtime.
        $user2 = new User("Ana", "active"); // Espera um objecto Status, não string
    } catch (\TypeError $e) {
        echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
    }

    echo "<h3>Comparação com Constantes:</h3>
    <ul>
        <li>Type safety: Você pode 'tipar' (type hint) um Enum em uma função, proibindo qualquer outra string solta.</li>
        <li>Enums podem ter métodos integrados (ex: `label()`).</li>
        <li>Se integram muito bem com Match expressions.</li>
    </ul>";
}
