<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use App\Models\UserCourse;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Hash, DB, Log};
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Users And Roles";
        $users = User::with('roles')->where('type', 'admin')->orWhere('type', 'super_admin')->orderBy('created_at', 'ASC')->get();
        return view('backend.admin.pages.user.index', compact('title', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // exit();
        $title = "Add New User";
        $roles = Role::all();
        $courses = Course::select('id', 'title as name')->where('status', 'published')->get();
        return view('backend.admin.pages.user.create', compact('title', 'roles', 'courses'));
    }

    /**
     * Store a newly created resource in storage.
     * @param Request $request
     * @return RedirectResponse
     * @throws ValidationException
     */
    public function store(Request $request)
    {

        $permissionCourseId = json_encode($request->permission_course_id);



        $this->validate($request, [
            'name' => 'required|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|max:16',
        ]);

        if (empty($request->input('role'))) {
            toast('Please Select Role', 'warning');
            return  redirect()->back();
        }

        try {

            DB::beginTransaction();

            if ($permissionCourseId) {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'password_text' => $request->password,
                    'type' => 'admin',
                    'permission_course_id' => $permissionCourseId,
                    'is_delete' => true,
                ]);
            } else {
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make($request->password),
                    'password_text' => $request->password,
                    'type' => 'admin',
                    'is_delete' => true,
                ]);
            }



            $user->assignRole($request->input('role'));

            DB::commit();
        } catch (Exception $ex) {
            DB::rollBack();
            toast('Sorry, something went wrong' . $ex->getMessage(), 'error');
            return redirect()->back();
        }

        toast('User Created', 'success');
        return redirect()->route('admin.user.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $title = "Edit User";
        $roles = Role::all();
        $user = User::with('roles')->findOrFail($user->id);
        $courses = Course::select('id', 'title as name')->where('status', 'published')->get();


        // $userCourseIds = UserCourse::where('user_id', $user->id)->pluck('course_id');


        return view('backend.admin.pages.user.edit', compact('title', 'roles', 'user', 'courses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {     
       
        $this->validate($request, [
            'name' => 'required|max:50',
        ]);

        $permissionCourseId = json_encode($request->permission_course_id);

      

        if (!empty($request->role)) {

            if($request->input('password')){
            $user->update([

                'name' => $request->input('name'),
                'permission_course_id' => $permissionCourseId,
                'email' => $request->input('email'),
                'password' => Hash::make($request->input('password')),
                'password_text' => $request->input('password'),
            ]);
        }else{
            $user->update([
                'name' => $request->input('name'),
                'permission_course_id' => $permissionCourseId,
                'email' => $request->input('email'),
            ]);
        }

            $user->syncRoles($request->input('role'));

            
        } else {
            toast('Please Select Role', 'warning');
            return  redirect()->back();
        }
        toast('User Created', 'success');
        return redirect()->route('admin.user.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $user->delete();
        toast('User Delete Successfully...', 'success');
        return redirect()->route('admin.user.index');
    }
}
