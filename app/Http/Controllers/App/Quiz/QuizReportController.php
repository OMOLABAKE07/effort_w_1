<?php

namespace App\Http\Controllers\App\Quiz;

use App\Http\Controllers\Controller;
use App\Tenant\Quiz\QuizDuration;
use Illuminate\Http\Request;
use Inertia\Inertia;

class QuizReportController extends Controller
{
    public function Analytics($id)
    {
        $quiz = QuizDuration::join('quizzes as qz', 'qz.id', 'quiz_durations.quiz_id')
                            ->where(['quiz_durations.quiz_id' => $id])->get();
        return Inertia::render('App/Quiz/Report/Analytics', ['quizData' => $quiz]);
    }

    public function get_score_analytics(Request $request)
    {
        if ($request->has('filters')) {
            if($request->input('filters.score_range') != '')
            {
                $range = $request->input('filters.score_range');
                $quiz_id = $request->input('filters.quizId');
                $range_array = [];

                $quiz = QuizDuration::join('quizzes as qz', 'qz.id', 'quiz_durations.quiz_id')
                                    ->where(['quiz_durations.quiz_id' => $quiz_id]);

                $quiz_count = $quiz->count();
                $max_score = $quiz->max('quiz_durations.score');
                $class_distribution = [];
                $class_values = [];
                $cummulative_count = 0;

                if($range == 1)
                {
                    $highest_class_interval = 0.99;
                    $lowest_class_interval = 0;

                    while($lowest_class_interval <= $max_score)
                    {
                        $range_text = $lowest_class_interval. ' - ' . $highest_class_interval;
                        $range_count =  QuizDuration::join('quizzes as qz', 'qz.id', 'quiz_durations.quiz_id')
                                                    ->where(['quiz_durations.quiz_id' => $quiz_id])
                                                    ->whereBetween('quiz_durations.score', [$lowest_class_interval, $highest_class_interval])->count();
                        $cummulative_count += $range_count;
                        array_push($range_array, [
                            'range' => $range_text,
                            'range_count' => $range_count,
                            'cummulative' => $cummulative_count
                        ]);
                        array_push($class_distribution, $range_text);
                        array_push($class_values, $range_count);
                        $highest_class_interval += $range;
                        $lowest_class_interval += $range;
                    }
                }
                else {
                    $highest_class_interval = $range - 1;
                    $lowest_class_interval = 0;

                    while($lowest_class_interval <= $max_score)
                    {
                        $range_text = $lowest_class_interval. ' - ' . $highest_class_interval;
                        $range_count = QuizDuration::join('quizzes as qz', 'qz.id', 'quiz_durations.quiz_id')
                                                    ->where(['quiz_durations.quiz_id' => $quiz_id])
                                                    ->whereBetween('score', [$lowest_class_interval, $highest_class_interval])->count();
                        $cummulative_count += $range_count;
                        array_push($range_array, [
                            'range' => $range_text,
                            'range_count' => $range_count,
                            'cummulative' => $cummulative_count
                        ]);
                        array_push($class_distribution, $range_text);
                        array_push($class_values, $range_count);

                        $highest_class_interval += $range;
                        $lowest_class_interval += $range;
                    }
                }
                return response()->json(['class_distribution' => $class_distribution, 'class_values' => $class_values, 'range_array' => $range_array]);
            }
        }
    }
}
