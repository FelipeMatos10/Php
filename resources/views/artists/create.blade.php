<h2>Cadastrar Novo Artista</h2>

<form action="{{ route('artists.store') }}" method="POST">
    @csrf
    <div>
        <label>Nome do Artista:</label>
        <input type="text" name="name" required>
    </div>
    <button type="submit">Salvar Artista</button>
</form>