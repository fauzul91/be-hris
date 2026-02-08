<?php

namespace App\Models;

use App\Enums\LeaveRequestStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveApplication extends Model
{
    use HasFactory;
    protected $casts = ['status' => LeaveRequestStatus::class];
    protected $fillable = ['user_id', 'start_date', 'end_date', 'reason', 'attachment_file', 'status', 'duration'];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
