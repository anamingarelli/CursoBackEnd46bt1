@extends('layouts.app')

@section('titulo', 'Editar Produto')

@section('conteudo')
<div class="card">
    <h2 style="color: #38bdf8; margin-top: 0;">Editar Produto: {{ $produto->sku }}</h2>

    <form action="{{ route('produtos.update', $produto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label>Categoria</label><br>
            <select name="categoria_id" style="width: 100%; padding: 8px;">
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id', $produto->categoria_id) == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Código SKU</label><br>
            <input type="text" name="sku" value="{{ old('sku', $produto->sku) }}" style="width: 100%; padding: 8px;">
            @error('sku') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Nome do Produto</label><br>
            <input type="text" name="nome" value="{{ old('nome', $produto->nome) }}" style="width: 100%; padding: 8px;">
            @error('nome') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Preço Unitário (R$)</label><br>
            <input type="number" step="0.01" name="preco" value="{{ old('preco', $produto->preco) }}" style="width: 100%; padding: 8px;">
            @error('preco') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 12px;">
            <label>Estoque</label><br>
            <input type="number" name="estoque" value="{{ old('estoque', $produto->estoque) }}" style="width: 100%; padding: 8px;">
            @error('estoque') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <div style="margin-bottom: 16px;">
            <label>Nova Imagem (opcional)</label><br>
            <input type="file" name="imagem">
            @error('imagem') <p style="color: #f87171;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Atualizar Produto</button>
        <a href="{{ route('produtos.index') }}" class="btn" style="background: #475569;">Cancelar</a>
    </form>
</div>
@endsection