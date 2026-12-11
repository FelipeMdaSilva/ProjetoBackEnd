<p>
    <label for="tutor_id">Tutor</label>
    <select id="tutor_id" name="tutor_id">
        <option value="">Selecione um tutor</option>
        @foreach ($tutores as $tutor)
            <option value="{{ $tutor->id }}" @selected(old('tutor_id', $pet->tutor_id ?? '') == $tutor->id)>
                {{ $tutor->nome }}
            </option>
        @endforeach
    </select>
    @error('tutor_id')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="nome">Nome</label>
    <input type="text" id="nome" name="nome" value="{{ old('nome', $pet->nome ?? '') }}">
    @error('nome')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="especie">Espécie</label>
    <input type="text" id="especie" name="especie" value="{{ old('especie', $pet->especie ?? '') }}">
    @error('especie')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="raca">Raça</label>
    <input type="text" id="raca" name="raca" value="{{ old('raca', $pet->raca ?? '') }}">
    @error('raca')
        <span>{{ $message }}</span>
    @enderror
</p>

<p>
    <label for="porte">Porte</label>
    <select id="porte" name="porte">
        <option value="">Selecione um porte</option>
        <option value="pequeno" @selected(old('porte', $pet->porte ?? '') === 'pequeno')>Pequeno</option>
        <option value="medio" @selected(old('porte', $pet->porte ?? '') === 'medio')>Médio</option>
        <option value="grande" @selected(old('porte', $pet->porte ?? '') === 'grande')>Grande</option>
    </select>
    @error('porte')
        <span>{{ $message }}</span>
    @enderror
</p>
