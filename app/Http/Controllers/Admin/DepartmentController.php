<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartmentController extends Controller
{
    public function index() { return view('admin.departments.index', ['items' => Department::withCount('tests')->latest()->paginate(10)]); }
    public function create() { return view('admin.departments.form', ['item' => null]); }

    public function store(Request $r)
    {
        Department::create($this->valid($r));
        return redirect()->route('admin.departments.index')->with('success', 'Department added.');
    }

    public function edit(Department $department) { return view('admin.departments.form', ['item' => $department]); }

    public function update(Request $r, Department $department)
    {
        $department->update($this->valid($r, $department->department_id));
        return redirect()->route('admin.departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->tests()->exists()) {
            return back()->with('error', 'Cannot delete: this department still has tests.');
        }
        $department->delete();
        return back()->with('success', 'Department deleted.');
    }

    private function valid(Request $r, $id = null): array
    {
        return $r->validate([
            'department_name' => ['required', 'string', 'max:100', Rule::unique('departments', 'department_name')->ignore($id, 'department_id')],
            'description' => 'nullable|string',
        ]);
    }
}
