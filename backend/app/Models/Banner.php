<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model {
    protected $fillable = ['name','image_url','link_url','slot','is_active','start_date','end_date','click_count'];
    protected $casts = ['is_active'=>'boolean','start_date'=>'date','end_date'=>'date'];

    public function scopeActive($q) {
        return $q->where('is_active', true)
                 ->where(fn($q) => $q->whereNull('start_date')->orWhere('start_date','<=',now()))
                 ->where(fn($q) => $q->whereNull('end_date')->orWhere('end_date','>=',now()));
    }
    public function scopeForSlot($q, string $slot) { return $q->where('slot', $slot); }
}
