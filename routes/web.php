<?php

use App\Enum\UserStatus;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Laravel\Jetstream\Http\Controllers\Livewire\UserProfileController;

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'setLocale',
])->group(function () {
    Route::get('/user/profile', [UserProfileController::class, 'show'])
        ->name('profile.show');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'setLocale',
    'student',
    'status',
    'web'
])->controller(StudentController::class)
    ->group(function () {
        Route::view('/', 'index')->name('home');
        Route::view('/my-courses','my-courses')->name('my-courses');
        Route::get('/course/{slug}', 'CourseDetails')->name('course-details');
        Route::view('/my-orders','my-order')->name('my-order');
    });

Route::prefix('admin')
    ->middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
        'setLocale',
        'admin',
        'status',
        'web'
    ])
    ->controller(AdminController::class)
    ->group(function () {
        Route::get('/', function () {
            return redirect()->route('admin-course');
        });

        Route::get('/course', 'ShowCourse')->name('admin-course');
        Route::view('/course/create', 'admin.course-create')->name('admin-course-create');
        Route::post('/course/create', 'CreateCourse')->name('admin-course-create-post');
        Route::get('/course/edit/{slug}', 'EditCoursePage')->name('admin-course-edit');
        Route::post('/course/{id}/status-toggle', 'Toggle_Course_Status')->name('admin-course-toggle_status');
        Route::post('/course/edit/{slug}', 'EditCourse')->name('admin-course-edit-post');
        Route::get('/course/{slug}/teachers', 'ShowCourseTeacher')->name('admin-course-teacher');
        Route::post('/course/{course_id}/teacher/assign', 'AssaignCourseTeacher')->name('admin-course-teacher-assign');
        Route::post('/course/{course_id}/teacher/remove/{teacher_id}', 'RemoveCourseTeacher')->name('admin-course-teacher-remove');
        Route::get('/course/{slug}/lesson', "CourseLesson")->name("admin-course-lesson");
        Route::post('/course/{id}/lesson/create', 'CreateLesson')->name("admin-course-lesson-create");
        Route::post('/course/{course_id}/lesson/{id}/up', 'UpLesson')->name("admin-course-lesson-up");
        Route::post('/course/{course_id}/lesson/{id}/down', 'DownLesson')->name("admin-course-lesson-down");
        Route::post('/course/lesson/{id}/delete', 'DeleteLesson')->name("admin-course-lesson-delete");

        Route::view('/teacher', 'admin.teacher')->name('admin-teacher');
        Route::view('/teacher/create', 'admin.create-teacher')->name('admin-teacher-create');
        Route::post('/teacher/create', 'CreateTeacher')->name('admin-teacher-create-post');
        Route::post('/teacher/{id}/delete', 'DeleteTeacher')->name('admin-teacher-delete');

        Route::view('/student', 'admin.student')->name('admin-student');
        Route::post('/student/{id}/status-toggle', 'Toggle_Student_Status')->name('admin-student-toggle_status');
        Route::view('/categories', 'admin.categories')->name('admin-categories');
        Route::post('/categories/create', 'CreateCategories')->name('admin-categories-create');
        Route::post('/categories/delete/{id}', 'DeleteCategories')->name('admin-categories-delete');

        Route::view('/orders','admin.orders')->name('admin-order');

        Route::view('/enrollments','admin.enrollments')->name('admin-enrollment');
    });
Route::prefix('teacher')
    ->middleware([
        'auth:sanctum',
        config('jetstream.auth_session'),
        'verified',
        'setLocale',
        'teacher',
        'web'
    ])
    ->controller(TeacherController::class)
    ->group(function () {
        Route::get('/', 'ShowAssignedCourses')->name('teacher');
        Route::get('/course/{slug}', 'ShowCourseDetails')->name('teacher-course-details');
    });
Route::post('/lang/{la}', function ($la) {
    if ($la == 'bn' || $la == 'en') {
        Session::put('lang', $la);
        }
        // dd(Session::get('lang'));
    return redirect()->back();
})->name('setLanguage');


Route::get('/suspend', function () {
    $user = Auth::user();

    if ($user->status == UserStatus::ACTIVATED) return redirect('/');
    return view('suspend');
});
Route::prefix('payment')
->middleware('auth','web')

->controller(PaymentController::class)->group(function () {
        Route::post('/checkout/{course_id}', [
            PaymentController::class,
            'Checkout'
        ])->name('payment.checkout');

        Route::get('/success', [
            PaymentController::class,
            'success'
        ])->name('payment.success');

        Route::get('/cancel', [
            PaymentController::class,
            'cancel'
        ])->name('payment.cancel');
    });
Route::post('/stripe/webhook', [
    StripeWebhookController::class,
    'handle'
]);