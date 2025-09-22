<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 
        'status_id',
        'category_id',
        'plan_id',
    ];
    protected $allowFilter = [
        'id', 
        'name', 
        'status_id',
        'category_id',
        'plan_id',
];
    protected $allowSort = [
        'id', 
        'name', 
        'status_id',
        'category_id',
        'plan_id',
    ];

    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

     public function users()
    {
        return $this->hasMany(User::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function customizations()
    {
        return $this->hasMany(Customization::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }


    public function scopeIncluded($query)
    {
	//Lo que va aqui son los nombres que tienen las funciones de cada relacion en el modelo
        $allowedIncludes = ['agendas','appointments','services','users','status','plan','customizations','category'];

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
