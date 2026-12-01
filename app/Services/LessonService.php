<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

class LessonService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function UpLesson(string $course_id, string $id)
    {

        $lesson = Lesson::findOrFail($id);

        $cur_pos = $lesson->position;
        if ($lesson->position != 1) {
            $prev_lesson = Lesson::where([
                'course_id' => $course_id,
                'position' => $cur_pos - 1
            ])->firstOrFail();
            $lesson->position = $cur_pos - 1;
            $prev_lesson->position = $cur_pos;
            $lesson->save();
            $prev_lesson->save();
        }
    }
    public static function DownLesson(string $course_id, string $id)
    {
        $lesson = Lesson::findOrFail($id);
        $max_position = Lesson::where('course_id', $course_id)->max('position');
        $cur_pos = $lesson->position;
        if ($lesson->position != $max_position) {
            $next_lesson = Lesson::where([
                'course_id' => $course_id,
                'position' => $cur_pos + 1
            ])->firstOrFail();
            $lesson->position = $cur_pos + 1;
            $next_lesson->position = $cur_pos;
            $lesson->save();
            $next_lesson->save();
        }
    }
    public static function DeleteLesson(string $id)
    {
        DB::transaction(function () use ($id) {
            $lesson = Lesson::findOrFail($id);
            $position = $lesson->position;
            Lesson::where('course_id', $lesson->course_id)
                ->where('position', '>', $position)
                ->decrement('position');
            $lesson->delete();
        });
    }
    public static function CreateLesson(array $validated, Course $course)
    {
        $position = Lesson::where('course_id', $course->id)->max('position') + 1;
        Lesson::create([
            ...$validated,
            'course_id' => $course->id,
            'position' => $position
        ]);
    }
}
