<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Member extends Model { protected $fillable = ['fullname','position','course','email','bio','photo_path','facebook_url','github_url','linkedin_url']; }
