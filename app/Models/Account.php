<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $casts = [
    'active' => 'boolean',
];

public function scopeActive($query)
{
    return $query->where('active', true);
}

    protected $fillable = ['name', 'type', 'code', 'parent_id','active'];

   
    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id')->with('children'); // Recursive
    }

    public function journalEntries()
    {
        return $this->hasMany(JournalEntry::class, 'account_id');
    }

    public function getPathAttribute()
    {
        return $this->parent ? $this->parent->path . '/' . $this->id : $this->id;
    }

}