<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Reminder extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $appends = ['is_overdue', 'status_label'];

    protected function casts(): array
    {
        return [
            'due_date' => 'date:Y-m-d',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function proposal()
    {
        return $this->belongsTo(Proposal::class);
    }

    public function getIsOverdueAttribute()
    {
        if ($this->status === 'completed') {
            return false;
        }
        
        if (!$this->due_date) {
            return false;
        }

        // Compare due date strictly less than today (ignoring time)
        return $this->due_date->startOfDay()->isBefore(now()->startOfDay());
    }

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }
}
