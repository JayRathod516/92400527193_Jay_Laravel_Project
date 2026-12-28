<?php
namespace Database\Seeders;

use App\Models\{Department, LaboratoryTest, Patient, TestBooking, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Lab Admin', 'username' => 'admin', 'email' => 'admin@labcare.test', 'password' => 'Admin@123', 'role' => 'admin']);
        $u = User::create(['name' => 'Jay Rathod', 'username' => 'jay', 'email' => 'user@labcare.test', 'password' => 'User@123', 'role' => 'user']);

        $d = [];
        foreach (['Hematology', 'Biochemistry', 'Microbiology', 'Radiology'] as $n) {
            $d[$n] = Department::create(['department_name' => $n, 'description' => "$n department (sample)"]);
        }

        $tests = [
            ['Complete Blood Count', 'CBC01', 'Hematology', 500, 'No fasting required.', 'Available'],
            ['Blood Sugar', 'BS02', 'Biochemistry', 150, 'Fast for 8-10 hours.', 'Available'],
            ['Thyroid Profile', 'TH03', 'Biochemistry', 800, 'Morning sample preferred.', 'Unavailable'],
            ['Lipid Profile', 'LP04', 'Biochemistry', 700, 'Fast for 12 hours.', 'Available'],
            ['Urine Culture', 'UC05', 'Microbiology', 400, 'Use sterile container; midstream sample.', 'Available'],
            ['Chest X-Ray', 'XR06', 'Radiology', 600, 'Remove metal objects.', 'Available'],
        ];
        $t = [];
        foreach ($tests as [$name, $code, $dep, $price, $prep, $av]) {
            $t[$code] = LaboratoryTest::create(['test_name' => $name, 'test_code' => $code, 'department_id' => $d[$dep]->department_id,
                'price' => $price, 'preparation_instructions' => $prep, 'availability' => $av]);
        }

        $p1 = Patient::create(['user_id' => $u->id, 'patient_reference' => 'PT-1001', 'patient_name' => 'Jay Rathod', 'contact_number' => '9000000001', 'email' => 'user@labcare.test']);
        $p2 = Patient::create(['patient_reference' => 'PT-1002', 'patient_name' => 'Sample Patient 2', 'contact_number' => '9000000002']);
        $p3 = Patient::create(['patient_reference' => 'PT-1003', 'patient_name' => 'Sample Patient 3', 'contact_number' => '9000000003']);

        TestBooking::create(['patient_id' => $p1->patient_id, 'test_id' => $t['CBC01']->test_id, 'booking_date' => now()->addDay(), 'status' => 'Pending']);
        TestBooking::create(['patient_id' => $p1->patient_id, 'test_id' => $t['LP04']->test_id, 'booking_date' => now()->addDays(3), 'status' => 'Confirmed']);
        TestBooking::create(['patient_id' => $p2->patient_id, 'test_id' => $t['BS02']->test_id, 'booking_date' => now()->addDays(2), 'status' => 'Pending']);
        TestBooking::create(['patient_id' => $p3->patient_id, 'test_id' => $t['XR06']->test_id, 'booking_date' => now()->subDay(), 'status' => 'Cancelled']);
    }
}
