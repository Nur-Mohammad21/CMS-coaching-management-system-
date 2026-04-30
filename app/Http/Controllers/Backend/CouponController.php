<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "Coupon For All Courses";
        $coupons = Discount::where('course_id', null)->orderBy('id', 'DESC')->get();



        return  view('backend.admin.pages.coupon.index', compact('title', 'coupons'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Coupon";

        return  view('backend.admin.pages.coupon.create', compact('title'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'title' => 'required',
            'discount' => 'required',
        ]);

        Discount::create([
            'user_id' => Auth::id(),
            'title' => $request->input('title'),
            'discount' => $request->input('discount'),
            'usage_limit' => $request->input('usage_limit'),
            'code' => $request->input('code'),
            'discount_validity' => $request->input('discount_validity'),
        ]);

        toast('Coupon Created Successfully', 'success');
        return redirect()->route('admin.coupon.index');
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
        $title = "Edit Coupon";
        $discount = Discount::findOrFail($id);
        return  view('backend.admin.pages.coupon.edit', compact('title', 'discount'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'title' => 'required',
            'discount' => 'required',
        ]);
        $discount = Discount::findOrFail($id);
        $discount->update([
            'user_id' => Auth::id(),
            'title' => $request->input('title'),
            'discount' => $request->input('discount'),
            'usage_limit' => $request->input('usage_limit'),
            'code' => $request->input('code'),
            'discount_validity' => $request->input('discount_validity'),
        ]);

        toast('Course Update Successfully', 'success');
        return redirect()->route('admin.coupon.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Discount::findOrFail($id)->delete();
        toast('Coupon Delete Successfully','success');
        return redirect()->route('admin.coupon.index');
    }
}
