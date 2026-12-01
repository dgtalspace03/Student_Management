<?php

namespace App\Http\Controllers;

use App\Enum\CourseStatus;
use App\Models\Course;
use App\Models\Lesson;
use App\Services\StripeService;

use Illuminate\Support\Facades\Auth;


class StudentController extends Controller
{
protected StripeService $stripe;
    function __construct(StripeService $stripe)
    {
        $this->stripe = $stripe;
    }
 public function CourseDetails($slug){
   
    // dd(config('services.stripe.webhook_secret'));
    $course=Course::where('slug',$slug)->firstOrFail();
    if($course->status==CourseStatus::DEACTIVATED){
        return view('course-unavilable');
    }
    $student_enrolled=$course->students()->where('users.id',Auth::id())->first()!=null;
   
    $duration=Lesson::where('course_id',$course->id)->sum('duration');
   $hour=(int)($duration/60);
   $minute=$duration%60;
  
    return view('course-details',compact('course','hour','minute','student_enrolled'));
 }
}
