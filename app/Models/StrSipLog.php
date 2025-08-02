<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrSipLog extends Model
{
    protected $fillable = [
        'str_sip_id', 'edited_by', 'data_lama',
    ];

    protected $casts = [
        'data_lama' => 'array',
    ];

    public function editor()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }

    public function strSip()
    {
        return $this->belongsTo(StrSip::class);
    }
    
}
