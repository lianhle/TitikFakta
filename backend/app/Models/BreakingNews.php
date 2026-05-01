<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BreakingNews extends Model {
    protected $fillable = ['article_id','is_active','order'];
    protected $casts = ['is_active'=>'boolean'];
    public function article() { return $this->belongsTo(Article::class); }
    public function scopeActive($q) { return $q->where('is_active', true)->orderBy('order'); }
}
