<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KathaEpisode extends Model
{
    protected $table = 'katha_sikh_episodes';

    protected $fillable = ['katha_title', 'speaker_name', 'ang_or_sakhi', 'heard_on', 'paused_minute', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
