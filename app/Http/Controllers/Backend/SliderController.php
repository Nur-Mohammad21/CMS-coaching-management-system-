<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $title = "Slider List";
        $sliders = Slider::orderBy('serial', 'ASC')->get();
        return view('backend.admin.pages.slider.index', compact('title', 'sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $this->validate($request, [
            'image' => 'required|image|mimes:jpg,jpeg,png,webp',
        ]);

        Slider::create([
            'serial' => $request->input('serial'),
            'image' => uploadImage($request),
            'link' => $request->input('link'),
            'status' => 'published',
        ]);
        toast('Slider Created.....', 'success');
        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $title = "Edit Slider";
        $slider = Slider::findOrFail($id);
        return view('backend.admin.pages.slider.edit', compact('title', 'slider'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $slider = Slider::findOrFail($id);
        $this->validate($request, [
            'image' => 'mimes:jpg,jpeg,png,webp'
        ]);

        // if ($request->image) {
        //     if ($slider->image) {
        //         unlink($slider->image);
        //     }
        // }

        $slider->update([
            'serial' => $request->input('serial'),
            'image' => uploadImage($request),
            'is_read' => $request->filled('is_read'),
            'is_buy' => $request->filled('is_buy'),
            'link' => $request->input('link'),
            'status' => 'published',
        ]);
        toast('Slider Updated.....', 'success');
        return redirect()->route('admin.slider.index');
    }

    /**
     * Remove the specified resource from storage.
     * @param string $id
     * @return RedirectResponse
     */
    public function destroy(string $id)
    {
        if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $slider = Slider::findOrFail($id);

        if ($slider->image) {
            unlink($slider->image);
        }
        $slider->delete();
        toast('Slider Deleted.....', 'success');
        return redirect()->route('admin.slider.index');
    }
}
