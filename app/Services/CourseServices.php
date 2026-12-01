<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Models\Course;
use Illuminate\Support\Facades\Storage;

class CourseServices
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public static function Create(array $validated): Course
    {
        $slug = Str::slug($validated['title']);

        $originalSlug = $slug;
        $counter = 1;

        while (Course::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $thumbnail = $validated['thumbnail'];


        $thumbnail_url = $thumbnail->store('thumbnail', 'public');

        return Course::create([
            ...$validated,
            'thumbnail' => $thumbnail_url,
            'slug' => $slug
        ]);
    }
    public static function EditCourse(array $validated, Course $course)
    {

        $thumbnail_url = $course->thumbnail;

        if (isset($validated['thumbnail'])) {
            Storage::disk('public')->delete($course->thumbnail);
            $thumbnail = $validated['thumbnail'];
            $thumbnail_url = $thumbnail->store('thumbnail', 'public');
        }
        $course->update([
            ...$validated,
            'thumbnail' => $thumbnail_url,
        ]);
    }
}
