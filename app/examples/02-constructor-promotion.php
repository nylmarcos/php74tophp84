<?php
echo "<h1>2. Constructor Property Promotion</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    echo "<div style='color:red; font-weight:bold; border: 1px solid red; padding: 10px;'>
        O arquivo real tentará usar Constructor Property Promotion, o que causa Parse Error no PHP 7.4.<br>
        Para que esta página carregue sem quebrar o servidor inteiro com erro 500 no PHP 7, incluiremos um arquivo que só existe no PHP 8, ou simularemos o erro através de eval().
        </div>";
    
    try {
        eval('
        class UserPromoted {
            public function __construct(private string $name) {}
        }
        ');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado no PHP 7:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    // PHP 8+ code
    class UserPromoted {
        public function __construct(
            private string $name,
            public int $age = 18
        ) {}

        public function getInfo(): string {
            return "Name: {$this->name}, Age: {$this->age}";
        }
    }

    $user = new UserPromoted("Maria", 30);
    echo "Usuário criado com sucesso usando Constructor Promotion: <br>";
    echo $user->getInfo() . "<br>";

    echo "<h3>Antes (PHP 7):</h3>";
    echo "<pre>
class User {
    private string \$name;

    public function __construct(string \$name)
    {
        \$this->name = \$name;
    }
}
    </pre>";
}
