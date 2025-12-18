<?php

namespace App\Models;

use App\Enums\StatusEnum;
use Illuminate\Database\Eloquent\Model;

class ApprovalRequest extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'description',
        'status',
        'decision_note',
        'decided_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => StatusEnum::class,
            'decided_at' => 'datetime',
        ];
    }

    /**
     * Scope a query to only include pending requests.
     */
    public function scopePending($query)
    {
        return $query->where('status', StatusEnum::Pending->value);
    }

    /**
     * Scope a query to only include approved requests.
     */
    public function scopeApproved($query)
    {
        return $query->where('status', StatusEnum::Approved->value);
    }

    /**
     * Scope a query to only include rejected requests.
     */
    public function scopeRejected($query)
    {
        return $query->where('status', StatusEnum::Rejected->value);
    }

    /**
     * Approve the request.
     */
    public function approve(?string $note = null): void
    {
        if ($this->status !== StatusEnum::Pending) {
            throw new \RuntimeException('Only pending requests can be approved.');
        }

        $this->status = StatusEnum::Approved;
        $this->decision_note = $note;
        $this->decided_at = now();
        $this->save();
    }

    /**
     * Reject the request.
     */
    public function reject(?string $note = null): void
    {
        if ($this->status !== StatusEnum::Pending) {
            throw new \RuntimeException('Only pending requests can be rejected.');
        }

        $this->status = StatusEnum::Rejected;
        $this->decision_note = $note;
        $this->decided_at = now();
        $this->save();
    }
}
