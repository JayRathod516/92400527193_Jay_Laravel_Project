<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TestBooking extends Model
{
    protected $table = 'test_bookings';
    protected $primaryKey = 'booking_id';
    protected $fillable = ['patient_id', 'test_id', 'booking_date', 'status'];
    protected $casts = ['booking_date' => 'date'];
    public function patient() { return $this->belongsTo(Patient::class, 'patient_id'); }
    public function test() { return $this->belongsTo(LaboratoryTest::class, 'test_id'); }
}
