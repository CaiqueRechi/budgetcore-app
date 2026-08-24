<?php

namespace App\Models;

use App\Enums\ReceivableStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Receivable extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'client_id',
        'cash_account_id',
        'description',
        'amount',
        'due_date',
        'received_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'due_date' => 'date',
        'received_at' => 'datetime',
        'amount' => 'decimal:2',
        'status' => ReceivableStatus::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function cashAccount(): BelongsTo
    {
        return $this->belongsTo(CashAccount::class);
    }

    public function isReceived(): bool
    {
        return $this->status === ReceivableStatus::Received;
    }

    public function isOverdue(): bool
    {
        return $this->status === ReceivableStatus::Pending
            && $this->due_date->isPast();
    }
}
