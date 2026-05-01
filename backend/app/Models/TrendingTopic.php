<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TrendingTopic extends Model {
    protected $fillable = ['label','link_url','order','is_active','expires_at','created_by'];
    protected $casts = ['is_active'=>'boolean','expires_at'=>'datetime'];
    public function creator() { return $this->belongsTo(User::class, 'created_by'); }
    public function scopeActive($q) {
        return $q->where('is_active', true)
                 ->where(fn($q) => $q->whereNull('expires_at')->orWhere('expires_at','>=',now()))
                 ->orderBy('order');
    }
}
