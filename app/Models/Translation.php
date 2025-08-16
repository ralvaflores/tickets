<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Translation extends Model
{
    use HasFactory;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'translation_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'translation_key',
        'category',
        'description',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the translation texts for this translation.
     */
    public function translationTexts()
    {
        return $this->hasMany(TranslationText::class, 'translation_id', 'translation_id');
    }

    /**
     * Get only approved translation texts.
     */
    public function approvedTexts()
    {
        return $this->hasMany(TranslationText::class, 'translation_id', 'translation_id')
                    ->where('is_approved', true);
    }

    /**
     * Get translation text for a specific language.
     */
    public function getTextForLanguage(string $languageCode, bool $onlyApproved = true)
    {
        $query = $this->translationTexts()->where('language_code', $languageCode);
        
        if ($onlyApproved) {
            $query->where('is_approved', true);
        }
        
        return $query->first();
    }

    /**
     * Get the user who created this translation.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this translation.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Scope to get active translations.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get translations by category.
     */
    public function scopeByCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get all available categories.
     */
    public static function getCategories()
    {
        return self::distinct('category')->pluck('category')->sort();
    }

    /**
     * Check if translation has text for all active languages.
     */
    public function isCompleteForAllLanguages(): bool
    {
        $activeLanguages = Language::where('is_active', true)->count();
        $approvedTexts = $this->approvedTexts()->count();
        
        return $activeLanguages === $approvedTexts;
    }

    /**
     * Get completion percentage for this translation.
     */
    public function getCompletionPercentage(): float
    {
        $activeLanguages = Language::where('is_active', true)->count();
        $approvedTexts = $this->approvedTexts()->count();
        
        return $activeLanguages > 0 ? ($approvedTexts / $activeLanguages) * 100 : 0;
    }
}
