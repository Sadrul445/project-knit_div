<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Style;
use Illuminate\Http\Request;


class StyleController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware(['auth','role:Admin,HR,R&D,Merchandiser,Buyer']);
    // }

    public function index()
    {
        $user = auth()->user();

        if($user->hasRole('Buyer') || $user->hasRole('R&D')){
            $styles = Style::where('brand_id', $user->brand_id)->with('brand')->get();
        }else{
            $styles = Style::with('brand')->get();
        }

        return view('admin.styles.index', compact('styles'));
    }

    public function create()
    {
        $brands = Brand::all();
        return view('admin.styles.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'style_no'=>'required|unique:styles',
            'brand_id'=>'required|exists:brands,id',
            'front_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'back_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'challenge_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $style = new Style();
        $style->style_no = $request->style_no;
        $style->brand_id = $request->brand_id;
        $style->front_images = $this->uploadImages($request->file('front_images'));
        $style->back_images = $this->uploadImages($request->file('back_images'));
        $style->challenge_images = $this->uploadImages($request->file('challenge_images'));
        $style->save();

        return redirect()->route('styles.index')->with('success','Style created successfully.');
    }

    public function edit(Style $style)
    {
        $brands = Brand::all();
        return view('admin.styles.edit', compact('style','brands'));
    }

    public function update(Request $request, Style $style)
    {
        $request->validate([
            'style_no'=>'required|unique:styles,style_no,'.$style->id,
            'brand_id'=>'required|exists:brands,id',
            'front_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'back_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'challenge_images.*'=>'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $style->style_no = $request->style_no;
        $style->brand_id = $request->brand_id;

        if($request->file('front_images')) $style->front_images = $this->uploadImages($request->file('front_images'));
        if($request->file('back_images')) $style->back_images = $this->uploadImages($request->file('back_images'));
        if($request->file('challenge_images')) $style->challenge_images = $this->uploadImages($request->file('challenge_images'));

        $style->save();

        return redirect()->route('styles.index')->with('success','Style updated successfully.');
    }

    public function destroy(Style $style)
    {
        $style->delete();
        return redirect()->route('styles.index')->with('success','Style deleted successfully.');
    }

    // public function show(Style $style)
    // {
    //     return view('admin.styles.show', compact('style'));
    // }

    private function uploadImages($images)
    {
        $uploaded = [];
        if($images){
            foreach($images as $img){
                $filename = time().'_'.uniqid().'.'.$img->getClientOriginalExtension();
                $img->storeAs('public/styles', $filename);
                $uploaded[] = $filename;
            }
        }
        return json_encode($uploaded);
    }
}
