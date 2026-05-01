<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Page extends Model {
    protected $fillable = ['title','slug','body','is_published','seo_title','seo_desc'];
    protected $casts = ['is_published'=>'boolean'];
    public function scopePublished($q) { return $q->where('is_published', true); }
}
