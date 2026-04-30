<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;
use Carbon\Carbon;

class CourierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = 'Carete Courier Address';
        $courses = Course::all();
        $selectCourse = Course::findOrFail(courseId());
        return view('backend.admin.pages.courier.index', compact('title', 'courses', 'selectCourse'));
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
        //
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function generateAllStudent()
    {

        // $users = User::with('enrole')->orderBy('id', 'ASC')->get()->toArray();
        $courseId = courseId(); // Assuming courseId() returns the course ID
        $course = Course::findOrFail($courseId);
        
        // Get the enrollments with the specified course_id
        $enroles = Enrole::where('course_id', $courseId)
            ->orderBy('id', 'ASC')
            ->get();
        
        // Retrieve the user IDs from the enroles collection
        $userIds = $enroles->pluck('user_id');
        
        // Get users whose IDs are in the list of user IDs from the enroles
        $users = User::whereIn('id', $userIds)
            ->orderBy('id', 'ASC')
            ->get()
            ->toArray();
        
        $html = View::make('backend.admin.pages.courier.pdf', compact('users', 'course'));
        
        // Define the font path
        $fontPath = public_path('fonts');
        
        // Initialize mPDF
        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'fontDir' => array_merge($fontDirs, [$fontPath]),
            'fontdata' => array_merge($fontData, [
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf'
                ]
            ]),
            'default_font' => 'solaimanlipi',
            'margin_top' => 30, // Add top margin for the header
        ]);
        
        // Add a header to every page
        $header = '
        <div style="text-align: center; font-weight: bold; font-size: 14px;">
            Course: ' . $course->title . '
        </div>
        ';
        
        $mpdf->SetHTMLHeader($header);
        
        // Write the main content
        $mpdf->WriteHTML($html);
        
        // Output the PDF
        return $mpdf->Output($course->title . '-Courier-Address.pdf', 'I');
    }

    public function generateSpecificStudent(Request $request)
    {
            //  dd('lll');

        // $from = $request->input('from', 0);
        // $to = $request->input('to'); // Set a high number to include all if 'to' is not provided
            
       
        // if ($from > $to && $to != null) {
        //     toast('From value cannot be greater than To value', 'error');
        //     return redirect()->back()->with('error', 'From value cannot be greater than To value');
        // }
        // // Fetch users within the given range and sort in ASC order
        // // $users = User::whereBetween('id', [$from, $to])->orderBy('id', 'ASC')->get()->toArray();





        // $courseId = courseId(); // Assuming courseId() returns the course ID
        // $course = Course::findOrFail($courseId);

        // // Get the enrollments with the specified course_id
        // $enroles = Enrole::where('course_id', $courseId)
        //     ->orderBy('id', 'ASC')
        //     ->get();

        // // Retrieve the user IDs from the enroles collection
        // $userIds = $enroles->pluck('user_id');

        // if ($to) {
        //     // Get users whose IDs are in the list of user IDs from the enroles
        //     $users = User::whereIn('id', $userIds)
        //         ->orderBy('id', 'ASC')
        //         ->skip($from - 1) // Skip first ($from - 1) records
        //         ->take($to - $from + 1) // Get the next ($to - $from + 1) records
        //         ->get()
        //         ->toArray();
        // } else {

        //     $users = User::whereIn('id', $userIds)
        //         ->orderBy('id', 'ASC')
        //         ->skip($from - 1) // Skip first ($from - 1) records
        //         ->take(is_null($to) ? User::count() - $from + 1 : $to - $from + 1) // If $to is null, take records till the last one
        //         ->get()
        //         ->toArray();
           
        // }


        $from = $request->input('from'); // Date value (e.g., '2025-03-01')
        $to = $request->input('to'); // Date value (e.g., '2025-03-19')
        
        if ($from && $to && Carbon::parse($from)->gt(Carbon::parse($to))) {
            toast('From date cannot be greater than To date', 'error');
            return redirect()->back()->with('error', 'From date cannot be greater than To date');
        }
        
        $courseId = courseId(); // Assuming courseId() returns the course ID
        $course = Course::findOrFail($courseId);
        
        // Get the enrollments with the specified course_id
        $enroles = Enrole::where('course_id', $courseId)
            ->orderBy('id', 'ASC')
            ->get();
        
        // Retrieve the user IDs from the enroles collection
        $userIds = $enroles->pluck('user_id');
        
        // Filter users by date range
        $query = User::whereIn('id', $userIds)->orderBy('id', 'ASC');
        
        if ($from) {
            $query->whereDate('created_at', '>=', $from);
        }
        
        if ($to) {
            $query->whereDate('created_at', '<=', $to);
        }
        
        $users = $query->get()->toArray();
        
        // $html = 'sss';

        $html = View::make('backend.admin.pages.courier.specificpdf', compact('users', 'from','course','to'));

        // Define the font path
        $fontPath = public_path('fonts');

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];
        
        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];
        
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'fontDir' => array_merge($fontDirs, [$fontPath]),
            'fontdata' => array_merge($fontData, [
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf'
                ]
            ]),
            'default_font' => 'solaimanlipi',
            'margin_top' => 30, // Add top margin for the header
        ]);
        
        // Add a header to every page
        $header = '
        <div style="text-align: center; font-weight: bold; font-size: 14px;">
            Course: ' . $course->title . '
        </div>
        <p style="text-align: center;"> <span style="color: red;"> Date </span> : From '.$from.'   To '.$to.' </p>
        ';
        
        $mpdf->SetHTMLHeader($header);
        
        // Write the main content
        $mpdf->WriteHTML($html);
        
        // Output the PDF
        return $mpdf->Output($course->title . '-Courier-Address.pdf', 'I');
    }


}
