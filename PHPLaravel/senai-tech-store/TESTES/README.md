# 9. ROTEIRO COMPLETO DE HOMOLOGAÇÃO E TESTES NO LABORATÓRIO

## Execute no terminal a sequência de 8 testes de validação técnica para homologar a engenharia de dados:

#### Teste 1 — Limpeza e Criação Inicial das Tabelas:
Execute no terminal do VS Code:

`php artisan migrate:fresh`

Resultado Esperado: O Laravel apaga qualquer resíduo anterior e cria as tabelas categorias, fornecedores e produtos em ordem sequencial sem falhas de chave estrangeira.

![alt text](image.png)

### Teste 2 — Auditoria de Status das Migrations:
Execute:

`php artisan migrate:status`

Resultado Esperado: Uma tabela formatada exibindo todas as migrations com o status Ran: Yes e pertencentes ao Batch: 1.

![alt text](image-1.png)

### Teste 3 — Teste de Rollback Atômico:
Execute:

`php artisan migrate:rollback`

Resultado Esperado: O Laravel executa os métodos down() na ordem inversa exata (produtos ➔ fornecedores ➔ categorias), comprovando que não restaram constraints órfãs.

![alt text](image-2.png)

### Teste 4 — O Comando de Ouro (migrate:fresh --seed):
Execute:

`php artisan migrate:fresh --seed`

Resultado Esperado: As tabelas são recriadas e o terminal exibe:

Running seeders.
Database\Seeders\CategoriaSeeder ........... RUNNING
Database\Seeders\CategoriaSeeder ........... 15ms DONE
Database\Seeders\FornecedorSeeder .......... RUNNING
Database\Seeders\FornecedorSeeder .......... 28ms DONE
Database\Seeders\DatabaseSeeder ............ RUNNING
Database\Seeders\DatabaseSeeder ............ 240ms DONE

![alt text](image-3.png)

### Teste 5 — Auditoria no Terminal Interativo (Tinker):
Abra o Tinker para inspecionar os registros criados:

`php artisan tinker`

Execute os seguintes comandos dentro do Tinker:

App\Models\Categoria::count();
// Retorna: 6 (ou quantidade semeada)

![alt text](image-4.png)

App\Models\Produto::count();
// Retorna: 100

![alt text](image-5.png)

$p = App\Models\Produto::with(['categoria', 'fornecedor'])->first();

![alt text](image-6.png)

$p->nome;

![alt text](image-7.png)

$p->categoria->nome;

![alt text](image-8.png)

$p->fornecedor->razao_social;

![alt text](image-9.png)

exit;

![alt text](image-10.png)

### Teste 6 — Auditoria Visual no SGBD (pgAdmin / DBeaver):
Abra sua ferramenta de banco de dados e inspecione a tabela produtos.
Resultado Esperado: As colunas categoria_id e fornecedor_id estão preenchidas com números correspondentes a IDs reais existentes nas tabelas pai, e o campo preco exibe valores decimais formatados.

![alt text](image-11.png)

### Teste 7 — Homologação da Interface Web:
Inicie o servidor local:

php artisan serve

Acesse no navegador: http://localhost:8000/catalogo.
Resultado Esperado: O catálogo é renderizado com dados realistas, exibindo os 4 cards de KPIs calculados a partir dos 100 registros do banco, badges de estoque e links de paginação funcionais.

![alt text](image-12.png)

### Teste 8 — Teste de Integridade Referencial (restrictOnDelete):
No Tinker, tente apagar uma categoria que possui produtos:

php artisan tinker

$c = App\Models\Categoria::first();
$c->delete();

Resultado Esperado: O SGBD dispara uma QueryException com violação de integridade referencial (foreign key constraint fails), comprovando que o banco de dados está protegido contra corrupção de dados!

![alt text](image-13.png)