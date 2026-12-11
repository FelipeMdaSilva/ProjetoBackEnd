<p>
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="{{ old('nome', $tutor->nome ?? '') }}">
    @error('nome')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="telefone">Telefone</label>
    <input type="tel" id="telefone" name="telefone" value="{{ old('telefone', $tutor->telefone ?? '') }}">
    @error('telefone')
        <span>{{ $message }}</span>
    @enderror
</p>
