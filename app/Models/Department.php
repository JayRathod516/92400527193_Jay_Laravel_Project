<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $primaryKey = 'department_id';
    protected $fillable = ['department_name', 'description'];
    public function tests() { return $this->hasMany(LaboratoryTest::class, 'department_id'); }
}
