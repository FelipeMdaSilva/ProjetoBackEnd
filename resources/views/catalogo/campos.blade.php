<p>
    <label for="nome">Nome</label>
    <input id="nome" name="nome" type="text" maxlength="120" value="{{ old('nome', $item->nome ?? '') }}">
    @error('nome')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="descricao">Descrição</label>
    <textarea id="descricao" name="descricao" rows="4" maxlength="2000">{{ old('descricao', $item->descricao ?? '') }}</textarea>
    @error('descricao')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="tipo">Tipo</label>
    <select id="tipo" name="tipo">
        <option value="" @selected(old('tipo', $item->tipo ?? '') === '')>Selecione</option>
        <option value="produto" @selected(old('tipo', $item->tipo ?? '') === 'produto')>Produto</option>
        <option value="servico" @selected(old('tipo', $item->tipo ?? '') === 'servico')>Serviço</option>
    </select>
    @error('tipo')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="categoria">Categoria</label>
    <input id="categoria" name="categoria" type="text" maxlength="80" value="{{ old('categoria', $item->categoria ?? '') }}">
    @error('categoria')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="preco">Preço (R$)</label>
    <input id="preco" name="preco" type="number" step="0.01" min="0.01" max="99999999.99" value="{{ old('preco', $item->preco ?? '') }}">
    @error('preco')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="status">Status</label>
    <select id="status" name="status">
        <option value="ativo" @selected(old('status', $item->status ?? '') === 'ativo')>Ativo</option>
        <option value="inativo" @selected(old('status', $item->status ?? '') === 'inativo')>Inativo</option>
    </select>
    @error('status')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="estoque">Estoque (apenas para produto)</label>
    <input id="estoque" name="estoque" type="number" min="0" step="1" value="{{ old('estoque', $item->estoque ?? '') }}">
    @error('estoque')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="duracao_minutos">Duração em minutos (apenas para serviço)</label>
    <input id="duracao_minutos" name="duracao_minutos" type="number" min="1" step="1" value="{{ old('duracao_minutos', $item->duracao_minutos ?? '') }}">
    @error('duracao_minutos')
        <span>{{ $message }}</span>
    @enderror
</p>
