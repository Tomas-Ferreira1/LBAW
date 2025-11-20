<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    // CORREÇÃO DO ERRO: Definir explicitamente o nome da tabela (singular)
    protected $table = 'post';

    // Desativar timestamps automáticos (porque o SQL usa 'dateTime' manual)
    public $timestamps = false;

    protected $fillable = [
        'title',
        'text',
        'coverPhoto',
        'dateTime',
        'author_id',
        'group_id',
        'isActive',
    ];

    /**
     * Relação: Post pertence a um User (Autor)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Relação: Post tem muitos Comentários
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
    }
}
