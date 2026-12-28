<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $primaryKey = 'patient_id';
    protected $fillable = ['user_id', 'patient_reference', 'patient_name', 'contact_number', 'email'];
    public function bookings() { return $this->hasMany(TestBooking::class, 'patient_id'); }
}
