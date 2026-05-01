<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Media extends Model {
    protected $fillable = [
        'uploader_id','file_path','original_name','mime_type',
        'size','alt_text','caption','disk'
    ];
    public function uploader() { return $this->belongsTo(User::class, 'uploader_id'); }
}
