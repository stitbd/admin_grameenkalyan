<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    use HasFactory;

    public $timestamps = true;

    protected $table = 'about_us';

    protected $guarded = ['id'];

    protected $dates = ['deleted_at'];

    protected $fillable = [
        'title',
        'banner_image',
        'mission_vision_title',
        'mission_vision_subtitle',
        'mission',
        'vision',
        'company_intro_title',
        'company_intro_description',
        'inception_banner_image',
        'inception_title',
        'inception_details',
        'presence_title',
        'presence_sub_title',
        'presence_banner_image',
        'presence_details',
        'impact_areas_title_one',
        'impact_areas_title_two',
        'impact_areas_title_three',
        'story_of_inception_title',
        'our_production_title',
        'our_production_subtitle',
        'board_members_title',
    ];
}
