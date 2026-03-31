<?php

namespace App\Models;

use Database\Factories\FormationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Formation extends Model
{
    /** @use HasFactory<FormationFactory> */
    use HasFactory;

    protected $fillable = [
        'category_id',
        'title_fr',
        'title_en',
        'short_description_fr',
        'short_description_en',
        'description_fr',
        'description_en',
        'image_path',
        'price',
        'duration',
        'level',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'published_at' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function sessions()
    {
        return $this->hasMany(TrainingSession::class);
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function title(string $locale = 'fr'): string
    {
        return $locale === 'en' ? $this->title_en : $this->title_fr;
    }

    public function shortDescription(string $locale = 'fr'): string
    {
        return $locale === 'en' ? $this->short_description_en : $this->short_description_fr;
    }

    public function description(string $locale = 'fr'): string
    {
        return $locale === 'en' ? $this->description_en : $this->description_fr;
    }

    public function imageUrl(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }
}
