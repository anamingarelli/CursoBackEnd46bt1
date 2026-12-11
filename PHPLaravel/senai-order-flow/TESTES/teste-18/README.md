# ROTEIRO DE HOMOLOGAÇÃO E TESTES NO LABORATÓRIO

## Execute cada teste abaixo e comprove o comportamento esperado:

### 1. Teste de Proteção CSRF:

Abra /produtos/create, use o DevTools (F12) para deletar 
o `<input type="hidden" name="_token">` do formulário e clique em Salvar Produto.

**Resultado esperado:** O Laravel bloqueia imediatamente com 419 Page Expired.


### 2. Teste de Preço Negativo e Estoque Negativo:

Envie preco = -50 e estoque = -3.

**Resultado esperado:** Redirecionamento automático com mensagens em português abaixo dos campos e demais dados preservados (old()).

![alt text](image.png)

### 3. Teste da Regra Customizada e Higienização (prepareForValidation):

Envie sku = " prd-9001 " (com espaços e minúsculas).
Resultado esperado: Convertido automaticamente para PRD-9001 e salvo com sucesso!
Envie sku = "ABC-123".
Resultado esperado: Bloqueado pela SkuIndustrialRule.

![alt text](image-1.png)

Teste de Upload Malicioso:
Tente enviar um arquivo .txt ou .php no campo de imagem.
Resultado esperado: Bloqueado pelas regras image e mimes.
Teste de Edição com SKU Inalterado:
Edite um produto existente alterando apenas o preço, sem mexer no sku.
Resultado esperado: Salvo com sucesso graças ao Rule::unique('produtos', 'sku')->ignore($produto).
