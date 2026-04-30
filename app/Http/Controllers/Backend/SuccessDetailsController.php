<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SuccessDetails;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use RealRashid\SweetAlert\Toaster;

class SuccessDetailsController extends Controller
{
  
   public function index()
    {
         if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $students = SuccessDetails::latest()->get();
        $title = "Student List";
        return view('backend.admin.pages.success.index', compact('students','title'));
    }

    public function create()
    {
         if (Auth::user()->type !== 'super_admin') {
            return redirect()->back();
        }
        $title = "আমাদের সাফল্য গাঁথা";
        return view('backend.admin.pages.success.create', compact('title'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // 'id' =>'required',
            'name' => 'required',
            'position' => 'required',
            'department' => 'required',
            ' college' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $imagePath = $request->file('image')->store('success', 'public');

        SuccessDetails::create([
            // 'id'=> $request->id,
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            ' college' => $request-> college,
            'image' => $imagePath,
        ]);

        toast('success', 'Created successfully');
        return redirect()->route('admin.success.index');
    }

    public function edit($id)
    {
        $data = SuccessDetails::findOrFail($id);
        return view('backend.admin.pages.success.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = SuccessDetails::findOrFail($id);

        $request->validate([
            // 'id'=> 'required',
            'name' => 'required',
            'position' => 'required',
            'department' => 'required',
            ' college' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('success', 'public');
            $data->image = $imagePath;
        }

        $data->update([
            // 'id'=> $request->id,
            'name' => $request->name,
            'position' => $request->position,
            'department' => $request->department,
            ' college' => $request-> college,
        ]);

        return redirect()->with('success', 'Updated successfully');
    }

    public function destroy($id)
    {
        $data = SuccessDetails::findOrFail($id);
        $data->delete();

        return back()->with('success', 'Deleted successfully');
    } 

}
