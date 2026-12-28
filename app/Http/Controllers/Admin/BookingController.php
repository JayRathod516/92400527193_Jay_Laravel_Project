<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{LaboratoryTest, Patient, TestBooking};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(Request $r)
    {
        $items = TestBooking::with(['patient', 'test'])
            ->when($r->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->whereHas('patient', fn ($p) => $p->where('patient_reference', 'like', "%$s%")->orWhere('patient_name', 'like', "%$s%"))
                ->orWhereHas('test', fn ($t) => $t->where('test_name', 'like', "%$s%")->orWhere('test_code', 'like', "%$s%"))))
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->date, fn ($q, $d) => $q->whereDate('booking_date', $d))
            ->latest('booking_date')->paginate(10)->withQueryString();
        return view('admin.bookings.index', compact('items'));
    }

    public function create() { return view('admin.bookings.form', $this->lists() + ['item' => null]); }

    public function store(Request $r)
    {
        TestBooking::create($this->valid($r));
        return redirect()->route('admin.bookings.index')->with('success', 'Booking created.');
    }

    public function edit(TestBooking $booking) { return view('admin.bookings.form', $this->lists() + ['item' => $booking]); }

    public function update(Request $r, TestBooking $booking)
    {
        $booking->update($this->valid($r, $booking));
        return redirect()->route('admin.bookings.index')->with('success', 'Booking updated.');
    }

    public function destroy(TestBooking $booking)
    {
        $booking->delete();
        return back()->with('success', 'Booking deleted.');
    }

    private function lists(): array
    {
        return ['patients' => Patient::orderBy('patient_reference')->get(), 'tests' => LaboratoryTest::where('availability', 'Available')->orderBy('test_name')->get()];
    }

    private function valid(Request $r, ?TestBooking $b = null): array
    {
        return $r->validate([
            'patient_id' => 'required|exists:patients,patient_id',
            'test_id' => ['required', 'exists:laboratory_tests,test_id',
                Rule::unique('test_bookings', 'test_id')->where(fn ($q) => $q
                    ->where('patient_id', $r->patient_id)->where('booking_date', $r->booking_date)->where('status', '!=', 'Cancelled'))
                    ->ignore($b?->booking_id, 'booking_id')],
            'booking_date' => $b ? 'required|date' : 'required|date|after_or_equal:today',
            'status' => 'required|in:Pending,Confirmed,Cancelled',
        ], ['test_id.unique' => 'This patient already has this test booked on that date.']);
    }
}
