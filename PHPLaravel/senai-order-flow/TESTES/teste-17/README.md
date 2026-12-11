# ROTEIRO COMPLETO DE HOMOLOGAÇÃO E TESTES NO LABORATÓRIO

## Execute a sequência de **7 testes** de verificação e auditoria de queries

### Teste 1 — Recriação e Carga do Banco:

Execute no terminal:

`php artisan migrate:fresh --seed`

Resultado Esperado: Todas as 6 tabelas são criadas e o DatabaseSeeder insere clientes, perfis financeiros, categorias, produtos e pedidos com itens na tabela pivô sem erros.

![alt text](image.png)

### Teste 2 — Auditoria do Relacionamento 1:1 no Tinker:

Abra o Tinker:

`php artisan tinker`

Execute:

`$c = App\Models\Cliente::first();`

![alt text](image-1.png)

`$c->perfilFinanceiro->limite_credito;`

![alt text](image-2.png)

>// Retorna o valor decimal do limite de crédito

### Teste 3 — Auditoria do Relacionamento N:N com Tabela Pivô:
No Tinker:

```php
$p = App\Models\Pedido::first();
$p->produtos->first()->pivot->quantidade;
```
// Retorna a quantidade gravada na tabela itens_pedido

![alt text](image-3.png)

### Teste 4 — Auditoria e Prova do Fim do Problema N+1 com DB::listen:

No Tinker, ative a escuta de consultas SQL reais:

```php 
DB::listen(function($query) { dump($query->sql); });
App\Models\Pedido::with(['cliente', 'produtos'])->get();
```

**Resultado Esperado:** O terminal imprime exatamente 3 queries SQL otimizadas com WHERE IN, comprovando que o problema N+1 foi aniquilado com 100% de eficácia!

![alt text](image-4.png)

![alt text](image-5.png)

![alt text](image-6.png)


### Teste 5 — Teste de Escopos Locais (Local Scopes):

No Tinker:

```php
App\Models\Pedido::aprovados()->count();
// Retorna a contagem apenas dos pedidos com status APROVADO
```

![alt text](image-7.png)

### Teste 6 — Homologação da Interface Web:

Inicie o servidor:

```php
php artisan serve
```

Acesse: `http://localhost:8000/pedidos`.

**Resultado Esperado:** A página lista os pedidos com seus clientes, a classificação do perfil de crédito (relação 1:1) e a contagem de itens calculada via withCount sem lentidão.

![alt text](image-8.png)

### Teste 7 — Detalhamento da Ficha do Pedido:

Clique em "Ver Itens (N:N)" em qualquer pedido.

**Resultado Esperado:** A view pedidos.show renderiza a tabela de produtos trazendo os dados da tabela pivô ($prod->pivot->quantidade e $prod->pivot->preco_unitario) e calcula o subtotal com precisão.

![alt text](image-9.png)