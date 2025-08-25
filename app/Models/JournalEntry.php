<?php
// JournalEntry Model
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JournalEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'journal_id', 
        'account_id', 
        'debit', 
        'credit', 
        'cost_center_id', 
        'activity_id', 
        'related_entity_id', 
        'related_entity_type', 
        'description',
    ];

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}