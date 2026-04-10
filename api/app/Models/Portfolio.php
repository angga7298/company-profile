<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Portfolio extends Model
{
    protected $fillable = ['title', 'short_description', 'detail', 'project_date'];

    public function images()
    {
        return $this->hasMany(PortfolioImage::class);
    }
}