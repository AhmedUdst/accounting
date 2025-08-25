<?php
// Journal Model
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Journal extends Model
{
    use HasFactory;

    protected $fillable = ['reference_no', 'date', 'description', 'attachments','status'];

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class);
    }
    
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}