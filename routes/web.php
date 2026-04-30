<?php

use App\Http\Controllers\Backend\TeacherController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Frontend\CourseController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/




Route::get('/prospectus', [PageController::class, 'prospectus'])->name('prospectus');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/publications', [PageController::class, 'publications'])->name('publications');
Route::get('/admin-prospectus', [PageController::class, 'index'])->name('admin.prospectus.index');
    Route::post('/admin-prospectus', [PageController::class, 'store'])->name('admin.prospectus.store');
    Route::delete('/admin/prospectus/{id}', [PageController::class, 'destroy'])->name('admin.prospectus.destroy');
Route::get('/admin-publications', [PageController::class, 'indexpublications'])->name('admin.publications.index');
    Route::post('/admin-publications', [PageController::class, 'storepublications'])->name('admin.publications.store');
    Route::delete('/admin/publications/{id}', [PageController::class, 'destroypublications'])->name('admin.publications.destroy');


Route::get('/dashboard', function () {
    if (Auth::user()->type == 'super_admin'||Auth::user()->type == 'admin'){
        return redirect()->route('admin.dashboard');
    }elseif (Auth::user()->type == 'student'){
        return redirect()->route('student.dashboard');
    }else{
        toast('Access Denied','error');
        return redirect()->back();
    }
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get("/cc", function (){
    \App\Models\Comment::create([
        'user_id' => Auth::id(),
        'course_id'=>courseId(),
        'commentable_id' => 1,
        'commentable_type' => "App\\Models\\Post",
        'message' => 'thsi si my alkasdjfl alskdfjlskad alskdfjlasd fsaldfkaslfd lasfjdlskadjf'
    ]);
});

Route::get('/teacher', [TeacherController::class, 'teacherIndex'])->name('teacher.index');
Route::get('/staff', [TeacherController::class, 'teacherStaff'])->name('teacher.staff');
Route::get('/about-us', [TeacherController::class, 'about'])->name('about.index');
Route::get('/course-list', [TeacherController::class, 'courseslist'])->name('course.index');
Route::get('/faq', [TeacherController::class, 'faq'])->name('faq');


Route::get('/check',function (){
    return ;

    //return \App\Models\User::with(['roles','roles.permissions'])->findOrFail(Auth::id());
});

Route::get('/course-details/{slug}', [CourseController::class, 'showDetails'])->name('courseDetails.details');




require __DIR__ . '/auth.php';
