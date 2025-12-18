<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $table = 'report'; 

    public $timestamps = false; 

    protected $fillable = [
        'description', 
        'reportstatus', 
        'reporttype', 
        'user_id', 
        'post_reported_id', 
        'user_reported_id',
        'comment_reported_id',
        'group_reported_id',
        'datetime'
    ];

    public function reporter() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reportedUser() {
        return $this->belongsTo(User::class, 'user_reported_id');
    }

    public function reportedPost() {
        return $this->belongsTo(Post::class, 'post_reported_id');
    }

    public function reportedComment() {
        return $this->belongsTo(Comment::class, 'comment_reported_id');
    }

    public function markAsResolved() {
        $this->reportstatus = 'resolved';
        $this->save();
    }
}