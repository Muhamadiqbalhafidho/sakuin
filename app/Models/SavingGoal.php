<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SavingGoal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'saving_goals';

    protected $fillable = [
        'name',
        'target_amount',
        'target_date',
        'description',
    ];

    protected $casts = [
        'target_amount' => 'integer',
        'target_date' => 'date',
    ];

    /**
     * Relasi dengan pengguna pemilik target tabungan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi dengan riwayat setoran dan penarikan.
     */
    public function movements(): HasMany
    {
        return $this->hasMany(
            SavingMovement::class,
            'saving_goal_id'
        );
    }
}
