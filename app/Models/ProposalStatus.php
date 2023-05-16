<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProposalStatus extends Model
{
    use HasFactory,SoftDeletes;
    protected $table = 'proposal_statuses';
    protected $guarded = [
        'id'
    ];
}
