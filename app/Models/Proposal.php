<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Proposal extends Model
{
    use HasFactory;
    protected $table = 'proposals';
    protected $guarded = [
        'id'
    ];
    public function user(){
        return $this->belongsTo('App\Models\User', 'user_id');
    }
    public function proposalStatus(){
        return $this->belongsTo('App\Models\ProposalStatus', 'proposal_status_id');
    }
}
