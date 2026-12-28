<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class LaboratoryTest extends Model
{
    protected $table = 'laboratory_tests';
    protected $primaryKey = 'test_id';
    protected $fillable = ['test_name', 'test_code', 'department_id', 'price', 'preparation_instructions', 'availability'];
    public function department() { return $this->belongsTo(Department::class, 'department_id'); }
    public function bookings() { return $this->hasMany(TestBooking::class, 'test_id'); }
}
