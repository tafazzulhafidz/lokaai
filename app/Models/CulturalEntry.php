<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CulturalEntry extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'region', 'province', 'summary', 'content', 'meaning', 'source_name', 'source_url', 'image_path', 'image_caption', 'contribution_id', 'published_at', 'verification_status', 'related_slugs'];
    protected $casts = ['related_slugs' => 'array', 'published_at' => 'datetime'];
    public function contribution() { return $this->belongsTo(Contribution::class); }
}
