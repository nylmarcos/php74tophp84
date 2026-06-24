# Laboratório de Comparação: PHP 7.4 vs PHP 8.4

Este é um laboratório prático para estudo das principais diferenças introduzidas entre o PHP 7.4 e o PHP 8.4, com foco em demonstrar os impactos reais na migração de sistemas legados.

## 🚀 Como subir o ambiente

Certifique-se de ter o Docker e Docker Compose instalados e rode o comando na raiz do projeto:

```bash
docker compose up -d
```

Isso irá construir duas imagens independentes e subir os seguintes serviços:
- **Nginx + PHP 7.4** rodando na porta `8074`
- **Nginx + PHP 8.4** rodando na porta `8084`

Ambos os ambientes compartilham a mesma pasta raiz `app/`, garantindo que você execute o exato mesmo código nas duas versões.

## 🌐 Como acessar

Acesse os links abaixo no seu navegador:

- **PHP 7.4:** [http://localhost:8074](http://localhost:8074)
- **PHP 8.4:** [http://localhost:8084](http://localhost:8084)

Você verá um índice com todos os exemplos interativos.

## 🧪 Como testar cada exemplo

1. Clique nos exemplos pelo índice da página.
2. Note que no **ambiente do PHP 7.4**, vários exemplos que utilizam a nova sintaxe do PHP 8+ vão gerar erros fatais (`Parse Error` ou `Fatal Error`). Isso é **esperado** e faz parte do laboratório para demonstrar que código moderno quebra compiladores antigos. Alguns exemplos usam `eval()` justamente para contornar a queda do servidor inteiro e mostrar o erro documentado na tela.
3. No **ambiente do PHP 8.4**, você verá o poder das novas propriedades funcionarem normalmente.

## ⚠️ Diferenças Observadas & Checklist de Migração (PHP 7 → 8.4)

### 1. Breaking Changes (Riscos em Sistemas Legados)
- **Comparações de Tipo (0 == "string")**: No PHP 8, a comparação inverteu. Strings não numéricas comparadas com 0 retornam `false`. Isso quebra lógicas de permissões legadas baseadas em loose comparisons (`==`). (Ver exemplo `14`)
- **TypeErrors Fatais**: No PHP 8 a tipagem é muito mais estrita internamente em funções nativas. Onde antes o PHP convertia valores implicitamente ou avisava (Warning), agora costuma ser `TypeError`.
- **Propriedades Dinâmicas**: Atribuir valor a uma propriedade não declarada (`$user->nome = 'Joao'`) lança um aviso de depreciação a partir do 8.2 e será Fatal no PHP 9. (Ver exemplo `13`).
- **Acesso à classe via string (::class)**: O comportamento interno de reflexão pode ser afetado se dependências legadas usam funções depreciadas de reflection.

### 2. Recursos Novos (O que adotar no novo código)
- **Match Expression (`match`)**: Substituto poderoso, limpo e com comparação estrita do obsoleto `switch`.
- **Constructor Property Promotion**: Escreva menos boilerplate no construtor de DTOs e Services (`public function __construct(private string $name) {}`).
- **Nullsafe Operator (`?->`)**: Chega de IFs aninhados (`if ($x !== null) { $x->y() }`).
- **Named Arguments**: Passe os parâmetros que você quiser, na ordem que quiser, deixando claro o propósito do dado (`createUser(role: 'admin')`).
- **Union Types (`int|string`) e Attributes (`#[Route]`)**: O fim da era onde metadados e tipagens complexas dependiam de comentários (`PHPDoc`).
- **Enums Nativos**: Substitua as constantes soltas das classes por tipagem real (`enum Status: string`).
- **Readonly Classes/Properties**: Garantia nativa de imutabilidade. Ideal para DTOs.
- **Fibers**: Concorrência nativa no PHP, base para código não-bloqueante (I/O assíncrono).
- **Property Hooks e Asymmetric Visibility (8.4)**: Crie getters/setters integrados e controle o acesso de escrita publicamente sem métodos extras.

### 3. Recursos Depreciados
- Retorno por referência nula e chamadas relativas soltas na memória.
- Funções antigas como `utf8_encode`, `strftime` e uso de constantes globais em namespaces não declarados.

Bom estudo!
