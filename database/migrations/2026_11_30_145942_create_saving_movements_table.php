<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SavingMovement extends Model
{
    use HasFactory;

    protected $table = 'saving_movements';

    protected $fillable = [
        'saving_goal_id',
        'type',
        'amount',
        'movement_date',
        'notes',
    ];

    protected $casts = [
        'amount' => 'integer',
        'movement_date' => 'date',
    ];

    /**
     * Relasi riwayat transaksi tabungan
     * dengan target tabungan.
     */
    public function savingGoal(): BelongsTo
    {
        return $this->belongsTo(
            SavingGoal::class,
            'saving_goal_id'
        );
    }
}
