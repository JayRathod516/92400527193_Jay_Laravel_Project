<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\LaboratoryTest;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;
        $b = $patient ? $patient->bookings() : null;
        return view('user.dashboard', [
            'patient' => $patient,
            'availableTests' => LaboratoryTest::where('availability', 'Available')->count(),
            'myTotal' => $b ? (clone $b)->count() : 0,
            'myPending' => $b ? (clone $b)->where('status', 'Pending')->count() : 0,
            'recent' => $b ? (clone $b)->with('test')->latest()->take(5)->get() : collect(),
        ]);
    }
}
