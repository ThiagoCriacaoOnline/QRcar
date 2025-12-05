<?php

namespace App\Models\Marketing;

use Illuminate\Database\Eloquent\Model;

class Slides extends Model
{
    protected $table = "tb_marketing_slides";

    protected $fillable = [
        'image',
        'title',
        'description',  
        'order',    
        'status',
        'url',                
        'internal_service',   
        'redirection_type',   
        'target'       
    ];

    protected $casts = [
        'order' => 'integer',
        'status' => 'integer',
    ];
}
