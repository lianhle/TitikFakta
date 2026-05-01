<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name','slug','email','password','role_id','avatar','bio','social_twitter','social_instagram','is_active'];
    protected $hidden = ['password','remember_token'];
    protected $casts = ['email_verified_at'=>'datetime','is_active'=>'boolean','last_login_at'=>'datetime'];

    public function role() { return $this->belongsTo(Role::class); }
    public function articles() { return $this->hasMany(Article::class, 'author_id'); }
    public function media() { return $this->hasMany(Media::class, 'uploader_id'); }

    public function hasRole(string $slug): bool
    {
        return $this->role && $this->role->slug === $slug;
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->role && in_array($this->role->slug, $slugs);
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(['super_admin','admin']);
    }

    public function isEditor(): bool
    {
        return $this->hasAnyRole(['super_admin','admin','editor']);
    }

    public function canPublish(): bool
    {
        return $this->hasAnyRole(['super_admin','admin','editor']);
    }
}
