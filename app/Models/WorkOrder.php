<?php

namespace App\Models;

use App\Enums\WorkOrderStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    protected $fillable = ['team_id', 'vehicle_id', 'created_by', 'assigned_to', 'status', 'problem', 'notes', 'date_in', 'date_out'];

    protected function casts(): array
    {
        return [
            'date_in' => 'date',
            'date_out' => 'date',
            'status' => WorkOrderStatus::class,
        ];
    }

    /** @return BelongsTo<Vehicle, $this> */
    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    /** @return BelongsTo<Customer, $this> */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /** @return HasMany<WorkOrderItem, $this> */
    public function items(): HasMany
    {
        return $this->hasMany(WorkOrderItem::class);
    }

    /** @return BelongsTo<Team, $this> */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /** @return BelongsTo<User, $this> */
    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /** @return BelongsTo<User, $this> */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function revenue(): int
    {
        return $this->items->sum(fn ($item) => $item->revenue());
    }

    public function cashCost(): int
    {
        return $this->items->sum(fn ($item) => $item->cashCost());
    }

    public function cashProfit(): int
    {
        return $this->revenue() - $this->cashCost();
    }

    public function trueProfit(): int
    {
        return $this->cashProfit() - $this->items->sum('time_value');
    }
}