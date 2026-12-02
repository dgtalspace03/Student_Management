<?php

namespace App\Http\Controllers;

use App\Actions\Fortify\CreateNewUser;
use App\Actions\Jetstream\DeleteUser;
use App\Enum\CourseStatus;

use App\Enum\UserStatus;
use App\Http\Requests\EditCourseRequest;
use App\Http\Requests\StoreCourseRequest;
use App\Mail\NewCourse;

use App\Models\Categories;
use App\Models\Course;
use App\Models\CourseTeacherAssignment;

use App\Models\Lesson;

use App\Models\Roles;
use App\Models\User;
use App\Services\CourseServices;
use App\Services\LessonService;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
    public function ShowCourse()
    {

        $all_courses = Course::with(['students', 'category'])->get();

        return view('admin.course', compact('all_courses'));
    }
    public function CreateCourse(StoreCourseRequest $request)
    {
        $validated = $request->validated();

        try {
            $course = CourseServices::Create($validated);
        } catch (\Throwable $th) {
            Log::error("Error " . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to add course');
        }
        $student_role = Roles::where('slug', 'student')->firstOrFail();
        $students = User::where('role_id', $student_role->id)->get();
        // dd($students);
        foreach ($students as $index => $student) {
            Mail::to($student->email)
                ->later(
                    now()->addSeconds(($index + 1) * 2),
                    new NewCourse($course)
                );
        }
        return redirect(route('admin-course'))->with('success', 'Course Added Successfully');
    }
    public function EditCoursePage($slug)
    {
        $course = Course::with('category')->where('slug', $slug)->firstOrFail();

        return view('admin.course-edit', compact('course'));
    }
    public function EditCourse(EditCourseRequest $request, $slug)
    {
        $course = Course::where('slug', $slug)->firstOrFail();
        $validated = $request->validated();

        try {

            CourseServices::EditCourse($validated, $course);
        } catch (\Throwable $th) {

            return redirect()->back()->with('error', 'Failed to edit course');
        }

        return redirect(route('admin-course'))->with('success', 'Course Edited Successfully');
    }
    public function Toggle_Course_Status($id)
    {
        $course = Course::findOrFail($id);
        if ($course->status == CourseStatus::ACTIVATED) {
            $course->status = CourseStatus::DEACTIVATED;
        } else {
            $course->status = CourseStatus::ACTIVATED;
        }
        $course->save();
        return redirect()->back()->with('success', 'Successfully updated course status');
    }
    public function ShowCourseTeacher($slug)
    {
        $course = Course::with('category')->where('slug', $slug)->firstOrFail();
        $teacher_role = Roles::where('slug', 'teacher')->firstOrFail();
        $unassigned_teacher = User::where('role_id', $teacher_role->id)->whereDoesntHave('courses', function ($q) use ($course) {
            $q->where('course_id', $course->id);
        })->get();

        return view('admin.course-teacher', compact('unassigned_teacher', 'course'));
    }
    public function AssaignCourseTeacher(Request $request, $course_id)
    {
        $request->validate([
            'teacher_id' => "required"
        ]);
        $teacher_id = $request->input('teacher_id');
        $teacher_role = Roles::where('slug', 'teacher')->firstOrFail();
        $teacher = User::where([
            [
                'role_id',
                '=',
                $teacher_role->id
            ],
            [
                'id',
                '=',
                $teacher_id
            ]
        ])->firstOrFail();
        $course = Course::findOrFail($course_id);
        CourseTeacherAssignment::create([
            'course_id' => $course->id,
            'teacher_id' => $teacher->id
        ]);
        return redirect()->back()->with('success', 'Teacher Added Successfully.');
    }
    public function RemoveCourseTeacher($course_id, $teacher_id)
    {
        $assigned_record = CourseTeacherAssignment::where([
            'course_id' => $course_id,
            'teacher_id' => $teacher_id
        ])->firstOrFail();
        $assigned_record->delete();
        return redirect()->back()->with('success', 'Teacher Removed Successfully.');
    }

    public function CreateTeacher(Request $request, CreateNewUser $create_new_user)
    {
        $teacher = $create_new_user->create($request->all(), 'teacher');
        if ($teacher->id) {
            return redirect(route('admin-teacher'))->with('success', 'New Teacher Added Successfully.');
        }
        return redirect()->back();
    }
    public function DeleteTeacher($id, DeleteUser $delete_user)
    {
        try {
            $teacher = User::findOrFail($id);
            $delete_user->delete($teacher);
            return redirect(route('admin-teacher'))->with('success', "Teacher Deleted Successfully");
        } catch (\Throwable $th) {
            return redirect(route('admin-teacher'))->with('error', "Failed to Delete Teacher");
        }
    }


    public function Toggle_Student_Status($id)
    {
        $student = User::findOrFail($id);
        if ($student->status === UserStatus::ACTIVATED) {
            $student->status = UserStatus::DEACTIVATED;
        } else {
            $student->status = UserStatus::ACTIVATED;
        }
        $student->save();
        return redirect()->back()->with('success', 'Successfully changed student status');
    }
    public function CourseLesson($slug)
    {
        $course = Course::with('lessons')->where('slug', $slug)->firstOrFail();

        return view('admin.course-lesson', compact('course'));
    }
    public function CreateLesson(Request $request, $id)
    {
        $course = Course::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|min:4|max:100',
            'duration' => 'numeric|min:1|max:1000'
        ]);
        try {
            LessonService::CreateLesson($validated, $course);
        } catch (\Throwable $th) {
            Log::error("LessonCreateError" . $th->getMessage());
            return redirect()->back()->with('error', 'Failed to create Lesson');
        }

        return redirect(route('admin-course-lesson', $course->slug))->with('success', 'Lesson added successfully');
    }
    public function UpLesson(string $course_id, string $id)
    {
        LessonService::UpLesson($course_id, $id);
        return redirect()->back();
    }
    public function DownLesson($course_id, $id)
    {
        LessonService::DownLesson($course_id, $id);
        return redirect()->back();
    }

    public function DeleteLesson($id)
    {
        try {
            LessonService::DeleteLesson($id);

            return redirect()->back()->with('success', 'Lesson Deleted Successfully');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete lesson');
        }
    }

    public function CreateCategories(Request $request)

    {
        $request->validate([
            'name' => 'required|string|min:3|max:30'
        ]);
        $name = $request->input('name');

        $slug = Str::slug($name);

        $request->merge([
            'slug' => $slug
        ]);

        $request->validate([
            'slug' => 'required|unique:categories,slug'
        ], [
            'slug.unique' => 'This name already exists. Please choose another name.'
        ]);
        Categories::create([
            'name' => $name,
            'slug' => $slug
        ]);
        return redirect(route('admin-categories'));
    }
    public function DeleteCategories($id)
    {
        $category = Categories::findOrFail($id);
        $course_count = count($category->courses);
        if ($course_count > 0) {
            return redirect()->back()->with('error', "This category is associated with $course_count course you can not delete it");
        }
        $category->delete();
        return redirect()->back()->with('success', "Category Deleted Successfully/");
    }
}
