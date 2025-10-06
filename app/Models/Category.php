<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Category extends Model
{
      use SoftDeletes, HasFactory;
      
    protected $guarded = [];

    /**
     * Local Scope: فلترة الكاتيجوريز الـ Active
     */
    public function scopeActive(Builder $query)
    {
        return $query->where('status', '=', 'active'); // أو أي عمود عندك بيميز الحالة
    }
     public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function parent()
{
    return $this->belongsTo(Category::class, 'parent_id', 'id')
                ->withDefault([
                    'name' => '—' // هيظهر لو مفيش Parent
                ]);
}

}
