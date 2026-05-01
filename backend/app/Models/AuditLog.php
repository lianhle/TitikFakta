<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model {
    public $timestamps = false;
    protected $fillable = ['user_id','action','target_type','target_id','payload','ip_address','created_at'];
    protected $casts = ['payload'=>'array','created_at'=>'datetime'];
    public function user() { return $this->belongsTo(User::class); }

    public static function record(string $action, $target = null, array $payload = []): void
    {
        static::create([
            'user_id'     => auth()->id(),
            'action'      => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id'   => $target?->id,
            'payload'     => $payload,
            'ip_address'  => request()->ip(),
            'created_at'  => now(),
        ]);
    }
}
