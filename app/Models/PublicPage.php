<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PublicPage extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'conteudo',
        'status',
        'exibir_no_rodape',
    ];

    protected $casts = [
        'exibir_no_rodape' => 'boolean',
    ];

    /**
     * Filtra apenas páginas com status publicada.
     */
    public function scopePublicadas($query)
    {
        return $query->where('status', 'publicada');
    }

    /**
     * Filtra páginas publicadas marcadas para exibição opcional no rodapé.
     */
    public function scopeNoRodape($query)
    {
        return $query->where('status', 'publicada')->where('exibir_no_rodape', true);
    }

    public function isPublicada(): bool
    {
        return $this->status === 'publicada';
    }

    /**
     * Converte o conteúdo Markdown para HTML seguro (sem scripts/XSS).
     */
    public function renderHtml(): string
    {
        return Str::markdown((string) $this->conteudo, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }
}
