<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignmentEditHistory extends Model
{
    protected $table = 'assignment_edit_history';
    
    public $timestamps = false; // We use edited_at instead
    
    protected $fillable = [
        'assignment_id',
        'field_name',
        'old_value',
        'new_value',
        'edited_by',
        'edited_at',
        'edit_reason',
    ];

    protected $casts = [
        'edited_at' => 'datetime',
    ];

    /**
     * Get the assignment that was edited.
     */
    public function assignment()
    {
        return $this->belongsTo(Assignment::class);
    }

    /**
     * Get the user who edited the assignment.
     */
    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}
