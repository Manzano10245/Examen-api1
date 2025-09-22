<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'category_id',
        'status_id',
        'business_id',
        
    ];
    protected $allowFilter = [
        'id', 
        'name', 
        'category_id',
        'status_id',
        'business_id',
    ];
    protected $allowSort = [
        'id', 
        'name', 
        'category_id',
        'status_id',
        'business_id',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function scopeIncluded($query)
    {
	//Lo que va aqui son los nombres que tienen las funciones de cada relacion en el modelo
        $allowedIncludes = ['appointments','business','category','status'];

        if (request()->has('include')) {
            $includes = explode(',', request('include'));
            $includes = array_intersect($includes, $allowedIncludes);
            $query->with($includes);
        }
            //http://api.launchix.test:8000/v1/blogs/?include=category,comments
        return $query;
    }

    public function scopeFilter(Builder $query)
    {

        if (empty($this->allowFilter) || empty(request('filter'))) {
            return;
        }

        $filters = request('filter');

        $allowFilter = collect($this->allowFilter);

        foreach ($filters as $filter => $value) {

            if ($allowFilter->contains($filter)) {

                $query->where($filter, 'LIKE', '%' . $value . '%');//nos retorna todos los registros que conincidad, asi sea en una porcion del texto
            }
        }
            http://api.launchix.test:8000/v1/tags/?filter[]=
    }
}
