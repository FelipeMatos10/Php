@extends('layouts.app')

@section('content')

    <!-- Criar Novo Post -->
    <div class="card">
        <h2>Criar Novo Post</h2>
    
        <form action="{{ route('posts.store') }}" method="POST">
            @csrf
    
            <div class="form-group">
                <label for="conteudo">O que você está pensando?</label>
                <textarea name="conteudo" id="conteudo" rows="5" placeholder="Escreva seu post aqui..." required>{{ old('conteudo') }}</textarea>
                
                @error('conteudo')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
    
            <button type="submit">Publicar Post</button>
            <a href="{{ route('posts.index') }}" class="btn-cancelar">Cancelar</a>
        </form>
    </div>

    @if ($posts->isEmpty())
        <div style="background-color: var(--card-bg); border: 1px solid var(--border-color); padding: 40px; text-align: center; border-radius: 12px; margin-top: 20px;">
            <div style="font-size: 3rem; margin-bottom: 15px;">🎵</div>
            <h2>Nenhum post por aqui...</h2>
        </div>
    @else
        <!-- Lista Geral de Posts -->
        <div class="songs-list">
            @foreach ($posts as $index => $post)
                <div class="song-item" style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; border-radius: 8px;">
                    <div class="song-details">
                        <span class="song-index">{{ $index + 1 }}</span>
                        <div>
                            <!-- Conteúdo do Post -->
                            <span class="song-title" style="font-weight: bold; font-size: 1.1rem;">{{ $post->conteudo }}</span>
                            
                            <div class="song-album-info" style="margin-top: 5px; color: #666;">
                                Autor: 
                                @if ($post->user)
                                    {{ $post->user->name }}
                                @else
                                    <span style="color: var(--text-muted);">Desconhecido</span>
                                @endif

                                <!-- Ações do Post (Apenas o dono do post edita/deleta) -->
                                @if(auth()->check() && auth()->id() === $post->user_id)
                                    <div style="margin-top: 5px;">
                                        <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('delete')
                                            <button type="submit" style="color: red;">Deletar Post</button>
                                        </form>
                                        <a href="{{ route('posts.edit', $post) }}">Editar Post</a>
                                    </div>
                                @endif
                            </div>

                            <!-- SEÇÃO DE COMENTÁRIOS -->
                            <div class="comments-section" style="margin-top: 15px; border-top: 1px dashed #ccc; padding-top: 10px;">
                                <h4>Comentários</h4>

                                <!-- Listar Comentários -->
                                @foreach ($post->comentarios as $comentario)
                                    <div style="background: #f9f9f9; padding: 8px; margin-bottom: 8px; border-radius: 4px;">
                                        <p><strong>{{ $comentario->user->name ?? 'Usuário' }}:</strong> {{ $comentario->conteudo }}</p>

                                        <!-- Autorização Visual: Botão de deletar aparece APENAS se o usuário logado for o dono do comentário -->
                                        @if(auth()->check() && auth()->id() === $comentario->user_id)
                                            <form action="{{ route('comentarios.destroy', $comentario->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" style="color: red; font-size: 0.85rem;">Deletar Comentário</button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach

                                <!-- Formulário para Adicionar Comentário (Qualquer usuário logado) -->
                                @auth
                                    <form action="{{ route('comentarios.store') }}" method="POST" style="margin-top: 10px;">
                                        @csrf
                                        <input type="hidden" name="post_id" value="{{ $post->id }}">
                                        <div>
                                            <textarea name="conteudo" placeholder="Escreva seu comentário..." required rows="2" style="width: 100%;"></textarea>
                                        </div>
                                        <button type="submit" style="margin-top: 5px;">Comentar</button>
                                    </form>
                                @endauth
                            </div>
                            <!-- FIM DA SEÇÃO DE COMENTÁRIOS -->

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection