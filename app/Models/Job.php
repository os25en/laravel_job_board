<?php

namespace App\Models;



class Job 
{
   public static function all(){
     return[
    ['title' => 'chef','salary' => '$5000'],
    ['title' => 'deisger','salary' => '$600'] 
    ];
   }
}
