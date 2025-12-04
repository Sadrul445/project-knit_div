<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth','role:Admin']);
    // }

    public function index()
    {
        $brands = Brand::all();
        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        return view('admin.brands.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:brands,name'
        ]);

        Brand::create(['name'=>$request->name]);

        return redirect()->route('brands.index')->with('success','Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'name'=>'required|unique:brands,name,'.$brand->id
        ]);

        $brand->update(['name'=>$request->name]);

        return redirect()->route('brands.index')->with('success','Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('success','Brand deleted successfully.');
    }

    // public function show(Brand $brand)
    // {
    //     return view('admin.brands.show', compact('brand'));
    // }
}
