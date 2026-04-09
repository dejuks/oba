<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'department', 'location', 'type', 'description',
        'requirements', 'attachments', 'application_url', 'status',
        'publish_date', 'expiry_date', 'views', 'created_by'
    ];

    protected $casts = [
        'attachments' => 'array',
        'publish_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('publish_date', '<=', now())
                     ->where('expiry_date', '>=', now());
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}