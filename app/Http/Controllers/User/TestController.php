<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\{Department, LaboratoryTest};
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index(Request $r)
    {
        $items = LaboratoryTest::with('department')->where('availability', 'Available')
            ->when($r->search, fn ($q, $s) => $q->where(fn ($w) => $w->where('test_name', 'like', "%$s%")->orWhere('test_code', 'like', "%$s%")))
            ->when($r->department_id, fn ($q, $d) => $q->where('department_id', $d))
            ->orderBy('test_name')->paginate(10)->withQueryString();
        return view('user.tests', ['items' => $items, 'departments' => Department::orderBy('department_name')->get()]);
    }
}
