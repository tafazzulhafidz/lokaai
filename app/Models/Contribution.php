<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contribution extends Model
{
    protected $fillable = ['user_id', 'title', 'category', 'region', 'province', 'description', 'meaning', 'source_name', 'source_url', 'contributor_name', 'image_path', 'image_caption', 'status', 'review_note'];
    public function user() { return $this->belongsTo(User::class); }
    public function culturalEntry() { return $this->hasOne(CulturalEntry::class); }
}
