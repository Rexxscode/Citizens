// app/Models/City.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class City extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'seed',
        'minecraft_version',
        'mode',
        'status',
        'world_size',
        'owner_id',
        'banner_url',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
        'world_size' => 'integer',
    ];

    protected $attributes = [
        'mode' => 'survival',
        'status' => 'active',
        'minecraft_version' => '1.20.1',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function activeProjects()
    {
        return $this->projects()->where('status', '!=', 'completed');
    }

    public function completedProjects()
    {
        return $this->projects()->where('status', 'completed');
    }

    // Accessor untuk progress
    public function getProgressAttribute()
    {
        $totalProjects = $this->projects()->count();
        if ($totalProjects === 0) return 0;

        $completedProjects = $this->completedProjects()->count();
        return ($completedProjects / $totalProjects) * 100;
    }
}
