<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreatePost extends Model
{
    protected $table = 'user_post';
    
    protected $fillable = [
        'group_id',
        'wing_id',
        'department_id',
        'user',
        'description',
        'created_by',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the group that owns the post.
     */
    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id', 'group_id');
    }

    /**
     * Get the user who created the post.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the assignments for the post.
     */
    public function assignments()
    {
        return $this->hasMany(Assignment::class, 'post_id');
    }

    /**
     * Get the wing associated with this post.
     */
    public function wing()
    {
        return $this->belongsTo(Wing::class, 'wing_id');
    }

    /**
     * Get the department associated with this post.
     */
    public function department()
    {
        return $this->belongsTo(NewDepartment::class, 'department_id');
    }
}
