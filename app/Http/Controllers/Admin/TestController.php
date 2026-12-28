<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Department, LaboratoryTest};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TestController extends Controller
{
    public function index(Request $r)
    {
        $items = LaboratoryTest::with('department')
            ->when($r->search, fn ($q, $s) => $q->where(fn ($w) => $w->where('test_name', 'like', "%$s%")->orWhere('test_code', 'like', "%$s%")))
            ->when($r->department_id, fn ($q, $d) => $q->where('department_id', $d))
            ->when($r->availability, fn ($q, $a) => $q->where('availability', $a))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.tests.index', ['items' => $items, 'departments' => Department::orderBy('department_name')->get()]);
    }

    public function create() { return view('admin.tests.form', ['item' => null, 'departments' => Department::orderBy('department_name')->get()]); }

    public function store(Request $r)
    {
        LaboratoryTest::create($this->valid($r));
        return redirect()->route('admin.tests.index')->with('success', 'Test added.');
    }

    public function show(LaboratoryTest $test) { return view('admin.tests.show', ['item' => $test->load('department')]); }

    public function edit(LaboratoryTest $test) { return view('admin.tests.form', ['item' => $test, 'departments' => Department::orderBy('department_name')->get()]); }

    public function update(Request $r, LaboratoryTest $test)
    {
        $test->update($this->valid($r, $test->test_id));
        return redirect()->route('admin.tests.index')->with('success', 'Test updated.');
    }

    public function destroy(LaboratoryTest $test)
    {
        $test->delete();
        return back()->with('success', 'Test deleted.');
    }

    private function valid(Request $r, $id = null): array
    {
        return $r->validate([
            'test_name' => 'required|string|max:150',
            'test_code' => ['required', 'string', 'max:50', Rule::unique('laboratory_tests', 'test_code')->ignore($id, 'test_id')],
            'department_id' => 'required|exists:departments,department_id',
            'price' => 'required|numeric|min:0|max:99999999.99',
            'preparation_instructions' => 'nullable|string',
            'availability' => 'required|in:Available,Unavailable',
        ]);
    }
}
