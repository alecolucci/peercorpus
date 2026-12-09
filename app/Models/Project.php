<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'owner_id',
    ];

    public function articles() {
        return $this->hasMany(Article::class);
    }
    
    public function tags() {
        return $this->hasMany(Tag::class);
    }
    
    public function team() {
        return $this->belongsToMany(User::class, 'project_users')->withPivot('role');
    }

    public function invitations() {
        return $this->hasMany(ProjectInvitation::class);
    }

    public function syncStatus(): string {
        $totalArticles = $this->articles()->count();

        if ($totalArticles === 0) {
            $newStatus = 'setup';
        } else {
            $pendingCount = $this->articles()->where('status', 'pending')->count();
            $conflictCount = $this->articles()->where('status', 'conflict')->count();
            $includedCount = $this->articles()->where('status', 'included')->count();
            $codedCount = $this->articles()->where('status', 'included')->has('tags')->count();

            if ($pendingCount === 0 && $conflictCount === 0 && ($includedCount === 0 || $codedCount >= $includedCount)) {
                $newStatus = 'completed';
            } elseif ($includedCount > 0 && $pendingCount === 0 && $conflictCount === 0) {
                $newStatus = 'coding';
            } else {
                $newStatus = 'screening';
            }
        }

        if ($this->status !== $newStatus) {
            $this->update(['status' => $newStatus]);
        }

        return $this->status;
    }
}