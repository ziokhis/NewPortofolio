<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileSetting extends Model
{
    protected $fillable = [
        'about_text',
        'contact_email',
        'instagram_handle',
        'whatsapp_number',
    ];
}
