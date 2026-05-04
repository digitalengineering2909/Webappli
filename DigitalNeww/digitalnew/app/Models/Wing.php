<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the users assigned to this wing
     * Note: This relationship will need to be implemented based on your business logic
     * For now, returning an empty collection since wings are separate from departments
     */
    public function users()
    {
        // This would need to be implemented based on how wings relate to users
        // For now, return empty collection
        return collect();
    }
}
