<?php
echo "<h1>14. Mudanças de comparação de tipos (String to Number)</h1>";
echo "<p>PHP VERSION: " . PHP_VERSION . "</p>";

echo "<h3>Comparação Não Estrita ( == )</h3>";

echo "<ul>";

// Caso 1
$result1 = (0 == "abc");
echo "<li><code>0 == 'abc'</code>: " . var_export($result1, true) . " 
    <span style='color:grey'>(PHP 7: true | PHP 8: false)</span></li>";

// Caso 2
$result2 = (0 == "");
echo "<li><code>0 == ''</code>: " . var_export($result2, true) . " 
    <span style='color:grey'>(PHP 7: true | PHP 8: false)</span></li>";

// Caso 3
$result3 = (0 == "0");
echo "<li><code>0 == '0'</code>: " . var_export($result3, true) . " 
    <span style='color:grey'>(PHP 7: true | PHP 8: true)</span></li>";

// Caso 4
$result4 = (0 == false);
echo "<li><code>0 == false</code>: " . var_export($result4, true) . " 
    <span style='color:grey'>(Permanece true pois ambos falsy)</span></li>";

echo "</ul>";

echo "<h3>O que mudou do PHP 7 para o PHP 8:</h3>
<p>No PHP 7, ao comparar um número com uma string não numérica (ex: <code>0 == 'abc'</code>), o PHP primeiro convertia a string para número (que virava 0) e depois comparava os números (0 == 0 -> true).</p>
<p>No PHP 8, a lógica inverteu para fazer mais sentido. Se a string não é puramente um número (como '123' ou '0'), o PHP converte o <b>número para string</b> e os compara como strings ('0' == 'abc' -> false). Isso quebrou muitos sistemas antigos que dependiam de comportamentos peculiares do PHP em comparações falhas.</p>";

echo "<h3>Casos de uso problemáticos:</h3>
<pre>
\$roleId = 0; // Ex: admin

// PHP 7: Avalia como true. Usuário entra! 
// PHP 8: Avalia como false. Acesso negado!
if (\$roleId == 'guest') { 
    echo 'Acesso liberado';
}
</pre>";
