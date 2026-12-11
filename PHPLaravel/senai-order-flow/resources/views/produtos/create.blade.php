@extends('layouts.app')

@section('titulo', 'Cadastrar Novo Produto')

@section('conteudo')
<div class="card" style="max-width: 650px; margin: 0 auto;">
    <h2 style="color: #38bdf8; margin-top: 0;">Cadastrar Novo Produto Industrial</h2>

    @if ($errors->any())
        <div style="margin-bottom: 16px; padding: 14px; background: #991b1b; border: 1px solid #f87171; color: #fecaca; border-radius: 6px;">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div style="margin-bottom: 14px;">
            <label for="categoria_id" style="display: block; font-weight: 600; margin-bottom: 4px;">Categoria</label>
            <select name="categoria_id" id="categoria_id" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc;">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="sku" style="display: block; font-weight: 600; margin-bottom: 4px;">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('sku')
                <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="margin-bottom: 14px;">
            <label for="nome" style="display: block; font-weight: 600; margin-bottom: 4px;">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('nome')
                <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 14px;">
            <div>
                <label for="preco" style="display: block; font-weight: 600; margin-bottom: 4px;">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @error('preco')
                    <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="estoque" style="display: block; font-weight: 600; margin-bottom: 4px;">Estoque Inicial</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', 0) }}" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
                @error('estoque')
                    <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 18px;">
            <label for="imagem" style="display: block; font-weight: 600; margin-bottom: 4px;">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            <input type="file" name="imagem" id="imagem" style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: #f8fafc; box-sizing: border-box;">
            @error('imagem')
                <p style="color: #f87171; font-size: 0.85rem; margin: 4px 0 0 0;">{{ $message }}</p>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn" style="cursor: pointer;">Salvar Produto</button>
            <a href="{{ route('produtos.index') }}" class="btn" style="background: #475569;">Voltar</a>
        </div>
    </form>
</div>
@endsection