<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'status_id',
    ];
    protected $allowFilter = [
        'id',
        'name', 
        'status_id',
    ];
    protected $allowSort = [
        'id',
        'name', 
        'status_id',
    ];

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }


    public function businesses()
    {
        return $this->hasMany(Business::class);
    }

    public function scopeIncluded($query)
    {
	//Lo que va aqui son los nombres que tienen las funciones de cada relacion en el modelo
        $allowedIncludes = ['status','services','users','businesses'];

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
