<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use App\Exports\CourierExport;
use Maatwebsite\Excel\Facades\Excel;
use Carbon\Carbon;

class CourierExcelController extends Controller
{
    public function index()
    {

        $title = 'Carete Excel For Courier';
        $courses = Course::all();
        $selectCourse = Course::findOrFail(courseId());
        return view('backend.admin.pages.courier.excel', compact('title', 'courses', 'selectCourse'));
    }


    public function generateexcelStudent(Request $request)
    {
        $staticData = $request->all(); // Static data

        // dd($staticData);
        $course_id = $request->course_id;
        // $users = User::where('type', 'student')
        //     ->whereHas('enroles', function ($query) use ($course_id) {
        //         $query->where('courses_id', $course_id);
        //     })
        //     ->get()
        //     ->toArray();


        $users = User::join('enroles', 'users.id', '=', 'enroles.user_id')
            ->where('users.type', 'student')
            ->where('enroles.course_id', $course_id)
            ->select('users.*')
            ->get()
            ->toArray();

        $mytime = Carbon::now();

        $fromDate = $request->from;
        if ($fromDate == null) {
            $fromDate = '2021-01-01';
        } else {
            $fromDate = $request->from;
        }

        $toDate = $request->to;
        if ($toDate == null) {
            $toDate = $mytime->toDateString();
        } else {
            $toDate = $request->to;
        }
        $filteredUsers = array_filter($users, function ($user) use ($fromDate, $toDate) {
            $userCreatedAt = isset($user['created_at']) ? $user['created_at'] : null;
            if ($userCreatedAt) {
                return $userCreatedAt >= $fromDate && $userCreatedAt <= $toDate;
            }
            return false;
        });

        return Excel::download(new CourierExport($filteredUsers, $staticData), 'couriers_data.xlsx');
    }
}
