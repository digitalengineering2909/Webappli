<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AddProject extends Model
{
    protected $table = 'add_project';

    protected $fillable = [
        'post_id', 'post_name', 'wing_id', 'department_id', 'location_id',
        'selecte_date', 'project_no', 'client', 'gst',
        'department', 'officer_name', 'department_name', // optional
        'project_name', 'start_date', 'end_date', 'value',
        'file_name', 'created_by', 'financial_year', 'status'
    ];
    

    public $timestamps = true;


    /**
     * Get the post that this project was created for.
     */
    public function post(): BelongsTo
    {
        return $this->belongsTo(\App\Models\CreatePost::class, 'post_id');
    }

    /**
     * Get the user who created this project.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the wing associated with this project.
     */
    public function assignedWing(): BelongsTo
    {
        return $this->belongsTo(Wing::class, 'wing_id');
    }

    /**
     * Get the department associated with this project.
     */
    public function assignedDepartment(): BelongsTo
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }

    /**
     * Get the location associated with this project.
     */
    public function assignedLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
}
