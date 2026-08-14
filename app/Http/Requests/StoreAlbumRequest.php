<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAlbumRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Deixa true pra permitir q o form passe
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'artist_id' => 'required|exists:artists,id',
            'release_year' => 'required|integer|min:1900|max:' . date('Y'),
            'genre' => 'required|in:Rock,Pop,Jazz,Hip Hop,Eletrônica',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Ei, o álbum precisa de um nome!',
            'title.max' => 'O nome ta muito grande, encurta ai.',
            'artist.required' => 'Esqueceu de colocar o artista man.',
            'release_year.required' => 'Coloca o ano q lançou.',
            'release_year.min' => 'Ano inválido (muito antigo).',
            'release_year.max' => 'O ano não pode ser no futuro né.',
            'genre.required' => 'Escolhe um gênero da lista.',
            'genre.in' => 'Esse gênero não é valido.',
        ];
    }
}
