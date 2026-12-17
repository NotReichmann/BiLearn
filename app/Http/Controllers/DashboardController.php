<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Major;
use App\Models\StudySet;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function overview(Request $request)
    {
        $user = $request->user();
        $majorId = $user->major_id ?? Major::orderBy('name')->value('id');

        $courses = Course::withCount('modules')->where('major_id', $majorId)->get();
        $totalModules = $courses->sum('modules_count');
        $completedModules = $user->modules()->wherePivot('is_completed', true)
            ->whereIn('modules.course_id', $courses->pluck('id'))
            ->count();

        $semesterCourses = $courses->where('semester', $user->current_semester)->count();
        $studySetCount = StudySet::where('user_id', $user->id)->count();
        $recentSets = StudySet::where('user_id', $user->id)
            ->withCount('modules')
            ->latest()
            ->take(5)
            ->get();

        $percent = $totalModules > 0 ? (int) round($completedModules / $totalModules * 100) : 0;

        return view('dashboard.overview', compact(
            'user', 'completedModules', 'totalModules', 'percent', 'semesterCourses', 'studySetCount', 'recentSets'
        ));
    }

    public function progress(Request $request)
    {
        $user = $request->user();
        $majorId = $user->major_id ?? Major::orderBy('name')->value('id');

        $completedIds = $user->modules()->wherePivot('is_completed', true)->pluck('modules.id')->all();

        $courses = Course::with('modules')
            ->where('major_id', $majorId)
            ->orderBy('semester')
            ->orderBy('code')
            ->get();

        $rows = $courses->map(function (Course $course) use ($completedIds) {
            $total = $course->modules->count();
            $done = $course->modules->filter(fn ($m) => in_array($m->id, $completedIds))->count();

            return (object) [
                'course' => $course,
                'total' => $total,
                'done' => $done,
                'percent' => $total > 0 ? (int) round($done / $total * 100) : 0,
                'next' => $course->modules->first(fn ($m) => ! in_array($m->id, $completedIds)) ?? $course->modules->first(),
            ];
        });

        $totalModules = $rows->sum('total');
        $totalDone = $rows->sum('done');
        $overall = $totalModules > 0 ? (int) round($totalDone / $totalModules * 100) : 0;
        $bySemester = $rows->groupBy(fn ($row) => $row->course->semester);

        return view('dashboard.progress', compact('bySemester', 'totalModules', 'totalDone', 'overall'));
    }
}
