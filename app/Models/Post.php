<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Http\Controllers\FileController;

class Post extends Model
{
    protected $table = 'post';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'text',
        'coverphoto',
        'datetime',
        'author_id',
        'rating',
        'group_id',
        'isactive',
    ];

    protected $casts = [
        'isactive' => 'boolean',
    ];

    protected $attributes = [
        'rating' => 0,
        'isactive' => true,
        'group_id' => null,
    ];

    /**
     * Relação: Post pertence a um User (Autor)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Relação: Post tem muitos Comentários
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'post_id');
    }

    //Many to Many relation with tags
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function getCoverPhoto()
    {
        return FileController::get('post', $this->id);
    }

    public function scopeFullTextSearch($query, $input)
    {
        if (!$input) {
            return $query;
        }

        $input = str_replace('!', '', $input);

        // $wordCount = str_word_count($input);

        // if ($wordCount > 1) {
        // return $query->whereRaw("search_vector @@ phraseto_tsquery('english', ?)", [$input])
        //     ->orderByRaw("ts_rank(search_vector, phraseto_tsquery('english', ?)) DESC", [$input]);
        // }

        $searchTerms = collect(explode(' ', trim($input)))
        ->map(fn($term) => trim($term) . ':*')
        ->filter()
        ->implode(' & ');

        // return $query->whereRaw("search_vector @@ to_tsquery('english', ?)", [$searchTerms])
        //     ->orderByRaw("ts_rank(search_vector, to_tsquery('english', ?)) DESC", [$searchTerms]);        

        $query = $query->whereRaw(
            "(search_vector @@ websearch_to_tsquery('english', ?) OR search_vector @@ websearch_to_tsquery('english', ?))",
            [$searchTerms, $input]
        );

        $query = $query->orderByRaw(
            "GREATEST(
                COALESCE(ts_rank(search_vector, websearch_to_tsquery('english', ?)), 0),
                COALESCE(ts_rank(search_vector, websearch_to_tsquery('english', ?)), 0)
            ) DESC",
            [$searchTerms, $input]
        );

        return $query;
    }
}
