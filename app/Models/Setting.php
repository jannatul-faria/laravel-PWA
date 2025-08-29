<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /** @use HasFactory<\Database\Factories\SettingFactory> */
    use HasFactory;
    protected $fillable = [
        'app_name','short_name','start_url','display','background_color','theme_color','orientation','status_bar',
        'icon_192','icon_512','pwa_version'
        ];
}
