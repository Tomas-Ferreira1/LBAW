<?php

namespace App\Models;

use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\FileController;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
        'isactive',
    ];

    protected $casts = [
        'isactive' => 'boolean',
    ];

    protected $attributes = [
        'rating' => 0,
        'isactive' => true,
    ];

    /**
     * Relação: Post pertence a um User (Autor)
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function votes()
    {
        return $this->belongsToMany(User::class, 'user_votes_post', 'post_id', 'user_id')
                    ->withPivot('rating'); 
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
        return File::get('post', $this->id);
    }

    public function scopeFullTextSearch($query, $input)
    {
        if (!$input) {
            return $query;
        }

        // Remove problematic characters that would make tsquery parsing fail
        $sanitized = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $input);
        $sanitized = trim(preg_replace('/\s+/u', ' ', $sanitized));

        if ($sanitized === '') {
            return $query;
        }

        $tokens = preg_split('/\s+/u', $sanitized, -1, PREG_SPLIT_NO_EMPTY);

        $searchTerms = collect($tokens)
            ->map(fn($term) => $term . ':*')
            ->implode(' & ');

        $phrase = $sanitized;

        $where = "(search_vector @@ phraseto_tsquery('english', ?) OR search_vector @@ to_tsquery('english', ?))";
        $order = "GREATEST(
            COALESCE(ts_rank(search_vector, phraseto_tsquery('english', ?)), 0),
            COALESCE(ts_rank(search_vector, to_tsquery('english', ?)), 0)
        ) DESC";

        return $query->whereRaw($where, [$phrase, $searchTerms])
            ->orderByRaw($order, [$phrase, $searchTerms]);
    }

    public function scopeActiveWithRelations($query): void
    {
        $query->where('isactive', 'true')
            ->with(['author', 'tags'])
            ->withCount('comments');
    }

    public function scopeWithRelations($query): void
    {
        $query->with(['author', 'tags'])
            ->withCount('comments');
    }

    public function scopeByTag($query, ?string $tagName): void
    {
        if ($tagName) {
            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }
    }

    public function scopeByTags($query, array $tags)
    {
        return $query->whereHas('tags', function ($q) use ($tags) {
            $q->whereIn('tag.id', $tags)
            ->orWhereIn('tag.name', $tags);
        });
    }

    public function scopeApplySorting($query, ?string $sort, ?string $search): void
    {
        if (!$search) {
            if ($sort === 'popular') {
                $query->orderBy('rating', 'desc');
            } else {
                $query->orderBy('datetime', 'desc');
            }
        }
    }

    public function scopeFilteredAndSorted($query, $request): void
    {
        $search = $request->query('search');
        $sort = $request->query('sort', 'date');
        $tag = $request->query('tag');

        $query->activeWithRelations()
            ->byTag($tag)
            ->search($search)
            ->applySorting($sort, $search);
    }

    public function addRating(Post $post)
    {
        $post->rating += 1;
        $post->save();
    }

    public function lessRating(Post $post)
    {
        $post->rating -= 1;
        $post->save();
    }
}
