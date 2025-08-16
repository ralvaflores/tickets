<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TranslationText extends Model
{
    use HasFactory;

    /**
     * The primary key for the model.
     *
     * @var string
     */
    protected $primaryKey = 'translation_text_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'translation_id',
        'language_code',
        'translated_text',
        'is_approved',
        'translated_by',
        'approved_by',
        'approved_at',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    /**
     * Get the translation that owns this text.
     */
    public function translation()
    {
        return $this->belongsTo(Translation::class, 'translation_id', 'translation_id');
    }

    /**
     * Get the language for this translation text.
     */
    public function language()
    {
        return $this->belongsTo(Language::class, 'language_code', 'code');
    }

    /**
     * Get the user who translated this text.
     */
    public function translator()
    {
        return $this->belongsTo(User::class, 'translated_by');
    }

    /**
     * Get the user who approved this text.
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Scope to get approved translations.
     */
    public function scopeApproved($query)
    {
        return $query->where('is_approved', true);
    }

    /**
     * Scope to get pending translations.
     */
    public function scopePending($query)
    {
        return $query->where('is_approved', false);
    }

    /**
     * Scope to get translations for a specific language.
     */
    public function scopeForLanguage($query, string $languageCode)
    {
        return $query->where('language_code', $languageCode);
    }

    /**
     * Approve this translation text.
     */
    public function approve(User $approver)
    {
        $this->update([
            'is_approved' => true,
            'approved_by' => $approver->id,
            'approved_at' => now(),
        ]);
    }

    /**
     * Reject this translation text.
     */
    public function reject()
    {
        $this->update([
            'is_approved' => false,
            'approved_by' => null,
            'approved_at' => null,
        ]);
    }

    /**
     * Check if this translation text is pending approval.
     */
    public function isPending(): bool
    {
        return !$this->is_approved;
    }

    /**
     * Get the status of this translation text.
     */
    public function getStatus(): string
    {
        return $this->is_approved ? 'approved' : 'pending';
    }
}
