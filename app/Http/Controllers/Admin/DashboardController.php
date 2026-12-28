<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{LaboratoryTest, TestBooking};

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalTests' => LaboratoryTest::count(),
            'availableTests' => LaboratoryTest::where('availability', 'Available')->count(),
            'totalBookings' => TestBooking::count(),
            'pending' => TestBooking::where('status', 'Pending')->count(),
            'recent' => TestBooking::with(['patient', 'test'])->latest()->take(5)->get(),
        ]);
    }
}
