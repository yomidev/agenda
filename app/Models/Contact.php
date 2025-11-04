<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = ['id', 'name', 'email', 'address', 'id_group'];

    public function group()
    {
        return $this->belongsTo(Group::class, 'id_group');
    }

    public function phones()
    {
        return $this->hasMany(Phone::class, 'id_contact');
    }
}