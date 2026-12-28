<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{LaboratoryTest, TestBooking};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private function patient() { return Auth::user()->patient ?? abort(403, 'No patient profile linked to this account.'); }

    public function index(Request $r)
    {
        $items = $this->patient()->bookings()->with('test.department')
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('booking_date')->paginate(10)->withQueryString();
        return view('user.bookings.index', compact('items'));
    }

    public function create(Request $r)
    {
        return view('user.bookings.create', [
            'patient' => $this->patient(),
            'tests' => LaboratoryTest::where('availability', 'Available')->orderBy('test_name')->get(),
            'selected' => $r->test_id,
        ]);
    }

    public function store(Request $r)
    {
        $patient = $this->patient();
        $data = $r->validate([
            'test_id' => ['required', Rule::exists('laboratory_tests', 'test_id')->where('availability', 'Available'),
                Rule::unique('test_bookings', 'test_id')->where(fn ($q) => $q
                    ->where('patient_id', $patient->patient_id)->where('booking_date', $r->booking_date)->where('status', '!=', 'Cancelled'))],
            'booking_date' => 'required|date|after_or_equal:today',
        ], ['test_id.unique' => 'You already booked this test for that date.']);

        TestBooking::create($data + ['patient_id' => $patient->patient_id, 'status' => 'Pending']);
        return redirect()->route('user.bookings.index')->with('success', 'Booking created. Status: Pending.');
    }

    public function cancel(TestBooking $booking)
    {
        abort_unless($booking->patient_id === $this->patient()->patient_id, 403);
        if ($booking->status !== 'Pending') {
            return back()->with('error', 'Only pending bookings can be cancelled.');
        }
        $booking->update(['status' => 'Cancelled']);
        return back()->with('success', 'Booking cancelled.');
    }
}
