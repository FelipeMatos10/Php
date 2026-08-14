

<h2>Cadastrar Novo Álbum</h2>

<form action="{{ route('albums.store') }}" method="POST">
    @csrf

    <div style="margin-bottom: 10px;">
        <label>Título do Álbum:</label><br>
        <input type="text" name="title" value="{{ old('title') }}">
        @error('title')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror
    </div>

    <div>
        <label>Artista:</label><br>
        <select name="artist_id">
            <option value="">Selecione o Artista...</option>
            @foreach($artists as $artist)
                <option value="{{ $artist->id }}">{{ $artist->name }}</option>
            @endforeach
        </select>
        @error('artist_id')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror
    </div>

    <div style="margin-bottom: 10px;">
        <label>Ano de Lançamento:</label><br>
        <input type="number" name="release_year" value="{{ old('release_year') }}">
        @error('release_year')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror
    </div>

    <div style="margin-bottom: 10px;">
        <label>Gênero:</label><br>
        <select name="genre">
            <option value="">Selecione...</option>
            <option value="Rock" {{ old('genre') == 'Rock' ? 'selected' : '' }}>Rock</option>
            <option value="Pop" {{ old('genre') == 'Pop' ? 'selected' : '' }}>Pop</option>
            <option value="Jazz" {{ old('genre') == 'Jazz' ? 'selected' : '' }}>Jazz</option>
            <option value="Hip Hop" {{ old('genre') == 'Hip Hop' ? 'selected' : '' }}>Hip Hop</option>
            <option value="Eletrônica" {{ old('genre') == 'Eletrônica' ? 'selected' : '' }}>Eletrônica</option>
        </select>
        @error('genre')
            <span style="color: red; font-size: 12px;">{{ $message }}</span>
        @enderror
    </div>

    <button type="submit">Salvar Álbum</button>
    <div class="mb-6">
    <a href="{{ route('artists.create') }}" class="inline-block px-5 py-2 bg-[#f53003] text-white rounded-sm font-medium text-sm">
        Cadastrar Novo Artista
    </a>
</div>
</form>