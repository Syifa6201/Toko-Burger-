<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Burger;

class BurgerAdminController extends Controller
{
    public function index()
    {
        $burgers = Burger::latest()->get();

        return view('admin.burger.index', compact('burgers'));
    }

    public function create()
    {
        return view('admin.burger.create');
    }

    public function store(Request $request)
    {
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images'),
                $imageName
            );
        }

        $stock = $request->input('stock');

        if ($stock === null || $stock === '') {
            $stock = 0;
        }

        Burger::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName,
            'stock' => (int) $stock,
        ]);

        return redirect('/admin/burger');
    }

    public function edit($id)
    {
        $burger = Burger::findOrFail($id);

        return view('admin.burger.edit', compact('burger'));
    }

    public function update(Request $request, $id)
    {
        $burger = Burger::findOrFail($id);

        $imageName = $burger->image;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();

            $request->image->move(
                public_path('images'),
                $imageName
            );
        }

        $stock = $request->input('stock');

        if ($stock === null || $stock === '') {
            $stock = 0;
        }

        $burger->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $imageName,
            'stock' => (int) $stock,
        ]);

        return redirect('/admin/burger');
    }

    public function destroy($id)
    {
        Burger::destroy($id);

        return redirect('/admin/burger');
    }
}