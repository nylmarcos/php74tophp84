<?php
echo "<h1>4. Nullsafe Operator</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

if (version_compare(PHP_VERSION, '8.0.0') < 0) {
    echo "<div style='color:red; font-weight:bold;'>Nullsafe operator `?->` gera Parse Error no PHP 7.4. Usando eval() para demonstrar o erro.</div>";
    try {
        eval('$a = null; $b = $a?->getSomething();');
    } catch (\Throwable $e) {
        echo "<br><strong>Erro gerado no PHP 7:</strong> " . $e->getMessage() . "<br>";
    }
} else {
    class Address {
        public function getCity(): string {
            return "São Paulo";
        }
    }

    class User {
        private ?Address $address = null;

        public function getAddress(): ?Address {
            return $this->address;
        }

        public function setAddress(Address $address): void {
            $this->address = $address;
        }
    }

    $userWithoutAddress = new User();
    
    $userWithAddress = new User();
    $userWithAddress->setAddress(new Address());

    echo "<h3>Sem Nullsafe Operator (PHP 7):</h3>";
    $city = null;
    if ($userWithoutAddress !== null) {
        $address = $userWithoutAddress->getAddress();
        if ($address !== null) {
            $city = $address->getCity();
        }
    }
    echo "Cidade (User sem endereço): " . var_export($city, true) . "<br>";

    echo "<h3>Com Nullsafe Operator (PHP 8+):</h3>";
    $city2 = $userWithoutAddress?->getAddress()?->getCity();
    echo "Cidade (User sem endereço): " . var_export($city2, true) . "<br>";

    $city3 = $userWithAddress?->getAddress()?->getCity();
    echo "Cidade (User com endereço): " . var_export($city3, true) . "<br>";

    echo "<h3>Cenário de Erro (O que acontecia no PHP 7 se não verificasse):</h3>";
    try {
        echo "Tentando acessar direto: \$userWithoutAddress->getAddress()->getCity()<br>";
        $cityError = $userWithoutAddress->getAddress()->getCity();
    } catch (\Error $e) {
        echo "<strong style='color:red;'>Erro capturado:</strong> " . $e->getMessage() . "<br>";
    }
}
