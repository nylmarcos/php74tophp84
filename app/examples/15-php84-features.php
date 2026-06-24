<?php
echo "<h1>15. Novidades do PHP 8.4</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.4.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Property Hooks e recursos do PHP 8.4 causam Parse Error em versões anteriores. Usando eval().</div>";
    try {
        eval('
        class TestHooks {
            public string $name {
                get => strtoupper($this->name);
                set(string $value) {
                    $this->name = trim($value);
                }
            }
        }');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    // 1. Property Hooks (A maior feature do 8.4)
    // Permite definir getters/setters embutidos diretamente na propriedade.
    class User {
        public string $firstName;
        public string $lastName;

        // Propriedade virtual com Hook GET
        public string $fullName {
            get => $this->firstName . ' ' . $this->lastName;
        }

        // Propriedade normal com Hook SET para sanitização
        public string $email {
            set(string $value) {
                if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    throw new \InvalidArgumentException("Email inválido");
                }
                // O PHP fornece $value magicamente
                $this->email = strtolower(trim($value));
            }
        }

        public function __construct(string $first, string $last) {
            $this->firstName = $first;
            $this->lastName = $last;
        }
    }

    $user = new User("Pedro", "Silva");
    $user->email = "  PEDRO@EXEMPLO.COM  ";

    echo "<h3>1. Property Hooks</h3>";
    echo "Nome Completo (Get Hook Virtual): <b>{$user->fullName}</b><br>";
    echo "Email Sanitizado (Set Hook): <b>{$user->email}</b><br>";

    // 2. new MyClass()->method() sem parênteses extras ao redor do new
    echo "<h3>2. Instanciação direta (new chaining) sem () extras</h3>";
    class Builder {
        public function build(): string {
            return "Construído!";
        }
    }
    // No PHP 8.3 e anterior, era necessário: (new Builder())->build();
    // No PHP 8.4:
    $result = new Builder()->build();
    echo "Resultado: <b>{$result}</b><br>";

    // 3. Novas funções nativas úteis
    echo "<h3>3. Novas funções úteis para Arrays (ex: array_find)</h3>";
    $users = [
        ['id' => 1, 'active' => false],
        ['id' => 2, 'active' => true],
        ['id' => 3, 'active' => true]
    ];
    // array_find retorna o primeiro elemento que satisfaz o callback
    $activeUser = array_find($users, fn($u) => $u['active']);
    echo "Primeiro usuário ativo (encontrado com array_find): " . var_export($activeUser, true) . "<br>";

    echo "<h3>4. Melhorias na tipagem</h3>
    <p>As novidades incluem Asymmetric Visibility (você pode definir `public private(set) string \$name` onde a leitura é pública mas a escrita é privada), o que facilita muito a criação de classes seguras sem ter que recorrer ao boilerplate de getters.</p>";
}
