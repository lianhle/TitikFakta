<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title','slug','excerpt','body','cover_image','cover_caption',
        'author_id','category_id','status','published_at','scheduled_at',
        'is_breaking','is_featured','view_count','seo_title','seo_desc',
        'canonical_url','correction_note','revision_note','read_time_min',
        'video_type', 'video_url', 'video_thumbnail', 'video_caption'
    ];

    protected $casts = [
        'published_at'  => 'datetime',
        'scheduled_at'  => 'datetime',
        'is_breaking'   => 'boolean',
        'is_featured'   => 'boolean',
    ];

    // Relationships
    public function author()   { return $this->belongsTo(User::class, 'author_id'); }
    public function category() { return $this->belongsTo(Category::class); }
    public function tags()     { return $this->belongsToMany(Tag::class, 'article_tags'); }
    public function revisions(){ return $this->hasMany(ArticleRevision::class)->latest(); }
    public function views()    { return $this->hasMany(ArticleView::class); }

    // Scopes
    public function scopePublished($q) { return $q->where('status','published')->whereNotNull('published_at'); }
    public function scopeFeatured($q)  { return $q->where('is_featured', true); }
    public function scopeBreaking($q)  { return $q->where('is_breaking', true); }
    public function scopeLatest($q)    { return $q->orderBy('published_at','desc'); }
    public function scopePopular($q, $period = '24h') {
        $date = match($period) {
            '7d'   => now()->subDays(7),
            '30d'  => now()->subDays(30),
            default=> now()->subHours(24),
        };
        return $q->where('published_at', '>=', $date)->orderBy('view_count','desc');
    }

    // Auto-generate slug & read time
    protected static function booted(): void
    {
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
            if (!empty($article->body)) {
                $wordCount = str_word_count(strip_tags($article->body));
                $article->read_time_min = max(1, ceil($wordCount / 200));
            }
        });
        static::updating(function ($article) {
            if (!empty($article->body)) {
                $wordCount = str_word_count(strip_tags($article->body));
                $article->read_time_min = max(1, ceil($wordCount / 200));
            }
        });
    }
}
