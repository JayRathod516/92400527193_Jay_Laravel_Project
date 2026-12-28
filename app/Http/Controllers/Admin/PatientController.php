<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(Request $r)
    {
        $items = Patient::when($r->search, fn ($q, $s) => $q->where(fn ($w) => $w->where('patient_name', 'like', "%$s%")->orWhere('patient_reference', 'like', "%$s%")))
            ->latest()->paginate(10)->withQueryString();
        return view('admin.patients.index', compact('items'));
    }

    public function create() { return view('admin.patients.form', ['item' => null]); }

    public function store(Request $r)
    {
        Patient::create($this->valid($r));
        return redirect()->route('admin.patients.index')->with('success', 'Patient added.');
    }

    public function edit(Patient $patient) { return view('admin.patients.form', ['item' => $patient]); }

    public function update(Request $r, Patient $patient)
    {
        $patient->update($this->valid($r, $patient->patient_id));
        return redirect()->route('admin.patients.index')->with('success', 'Patient updated.');
    }

    public function destroy(Patient $patient)
    {
        $patient->delete();
        return back()->with('success', 'Patient deleted.');
    }

    private function valid(Request $r, $id = null): array
    {
        return $r->validate([
            'patient_reference' => ['required', 'string', 'max:50', Rule::unique('patients', 'patient_reference')->ignore($id, 'patient_id')],
            'patient_name' => 'required|string|max:100',
            'contact_number' => 'nullable|digits_between:7,15',
            'email' => 'nullable|email|max:100',
        ]);
    }
}
