<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Http\Resources\CategoryResource;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'parent_id',
        'code',
        'name',
        'description',
        'status'
    ];

    public function parent()
    {
        return $this->belongsTo(
            Category::class,
            'parent_id'
        );
    }

    public function children()
    {
        return $this->hasMany(
            Category::class,
            'parent_id'
        );
    }
    public function tree()
    {
        return CategoryResource::collection(
            Category::with('children.children.children')
                ->whereNull('parent_id')
                ->get()
        );
    }
}
