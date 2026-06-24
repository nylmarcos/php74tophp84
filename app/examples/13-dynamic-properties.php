<?php
echo "<h1>13. Dynamic Properties Deprecated</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

class LegacyUser {
    public $email;
}

$user = new LegacyUser();
$user->email = "contato@exemplo.com";

echo "Setando propriedade declarada `email`: Sucesso ({$user->email})<br>";

echo "<h3>Atribuindo Propriedade Dinâmica não declarada (`\$user->name`):</h3>";

// Em PHP 7, isso era perfeitamente aceito e passava reto.
// No PHP 8.2+ isso gera um Deprecation Warning.
// No PHP 9 isso será um Fatal Error.
$user->name = "Pedro";

echo "Propriedade definida. Veja no log de erros do servidor se ocorreu um Warning (no PHP 8.2+). O valor gravado foi: " . $user->name . "<br>";

echo "<br><strong>Nota:</strong> Como a exibição de Warnings pode estar desabilitada no php.ini deste ambiente, estamos verificando na versão se foi disparado: ";
if (version_compare(PHP_VERSION, '8.2.0') >= 0) {
    echo "<br><strong style='color:orange;'>O PHP 8.2+ disparou um Deprecation Warning internamente para a linha acima.</strong>";
} else {
    echo "<br><strong style='color:green;'>O PHP 7 aceitou silenciosamente.</strong>";
}

echo "<h3>Como corrigir o legado:</h3>
<ul>
    <li>Declarar todas as propriedades na classe corretamente.</li>
    <li>Se você realmente precisa de propriedades dinâmicas de propósito (como em models dinâmicos), anote a classe com o Attribute <code>#[AllowDynamicProperties]</code>.</li>
    <li>A classe genérica nativa `stdClass` ainda suporta propriedades dinâmicas normalmente.</li>
</ul>";
