<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cake;
use Illuminate\Http\Request;

class CakeController extends Controller
{
    public function index()
    {
        $cakes = Cake::orderBy('created_at', 'desc')->get();
        return view('admin.cakes.index', compact('cakes'));
    }

    public function create()
    {
        $cake = new Cake();
        return view('admin.cakes.form', compact('cake'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'photo' => 'required|string',
            'description' => 'nullable|string',
        ]);

        Cake::create($request->all());

        return redirect()->route('admin.cakes')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function edit($id)
    {
        $cake = Cake::findOrFail($id);
        return view('admin.cakes.form', compact('cake'));
    }

    public function update(Request $request, $id)
    {
        $cake = Cake::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'photo' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $cake->update($request->all());

        return redirect()->route('admin.cakes')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy($id)
    {
        Cake::findOrFail($id)->delete();

        return redirect()->route('admin.cakes')
            ->with('success', 'تم حذف المنتج بنجاح');
    }
}
