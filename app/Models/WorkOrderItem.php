<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkOrderItem extends Model
{
    protected $fillable = [
        'work_order_id', 'type', 'description', 'quantity',
        'unit_price', 'unit_cost', 'time_value', 'performed_by', 'worker_name',
    ];

    /** @return BelongsTo<WorkOrder, $this> */
    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }

    /** @return BelongsTo<User, $this> */
    public function performedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function revenue(): int
    {
        return (int) round($this->quantity * $this->unit_price);
    }

    public function cashCost(): int
    {
        return (int) round($this->quantity * $this->unit_cost);
    }
}
