<?php

namespace App\Http\Controllers\App;

use App\AppSchemeOfWork;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Tenant\Classes;
use App\Tenant\Programme;
use App\Tenant\SchemeofWork;
use App\Tenant\Subject;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class SchemeOfWorkController extends Controller
{
  // 

  private $subschool_id;

  public function __construct()
  {
    $this->subschool_id = Cookie::get('current_sub_school');
  }

  /**
   *  func to get the list fo scheme of works
   */
  public function getSchemeofWork(Request $request)
  {
    //return $request->all();
    $scheme = DB::table('weeks')
      ->leftJoin('scheme_of_works', function ($join) use ($request) {
        $join->on('scheme_of_works.week_id', '=', 'weeks.id')
          ->where('scheme_of_works.classes_id', '=', $request->input('filters.class_id'))
          ->where('scheme_of_works.term_id', '=', $request->input('filters.term_id'))
          ->where('scheme_of_works.subject_id', '=', $request->input('filters.subject_id'))
          ->where('scheme_of_works.sub_school_id', '=', $this->subschool_id);
      })
      ->select('weeks.id as wk_id', 'weeks.week_name', 'scheme_of_works.*');

    return $scheme->get();
  }

  /**
   *  func to update scheme of work details
   */
  public function updateSchemeofWork(Request $request)
  {
    $scheme = SchemeofWork::firstOrNew(array(
      'subject_id' => $request->input('filters')['subject_id'],
      'classes_id' => $request->input('filters')['class_id'],
      'term_id' => $request->input('filters')['term_id'],
      'week_id' => $request->input('schemes')['wk_id'],
      'sub_school_id' => $this->subschool_id,
    ));
    $scheme->topic = $request->input('schemes')['topic'];
    $scheme->subtopic = $request->input('schemes')['subtopic'];
    $scheme->resource_links = $request->input('schemes')['resource_links'];
    $scheme->save();
  }

  //func to load scheme automatically
  public function loadSchemeofWork()
  {

    $sch = [];
    //  get all programmes available for subschool
    $programmes = Programme::join('divisions as d', 'd.id', 'programmes.division_id')
      ->where('d.sub_school_id', Cookie::get('current_sub_school'))->get();

    foreach ($programmes as $key => $programme) {
      $subjects = Subject::where(['prog_code' => $programme->prog_code, 'curriculum_id' => getActiveCurriculum()->id])->get();

      foreach ($subjects as $key => $subject) {
        $appscheme = AppSchemeOfWork::where(['subject_code' => $subject->subject_code, 'class_type' => str_replace('SSS_', '', $subject->prog_code)])->get();

        if ($appscheme) {
          foreach ($appscheme as $key => $sow) {
            $class = Classes::where('class_name', $sow->class_name)->first();
            $scheme = SchemeofWork::firstOrNew(array(
              'subject_id' => $subject->id,
              'classes_id' => $class->id,
              'term_id' => $sow->term,
              'week_id' => $sow->wk_id,
              'sub_school_id' => Cookie::get('current_sub_school'),
            ));
            $scheme->topic = $sow->topic;
            $scheme->subtopic = $sow->subtopic;
            $scheme->resource_links = $sow->resource_links;
            $scheme->save();
          }
        }
      }
    }
  }

  public function Index()
  {
    return Inertia::render('App/SchemeOfWork/Index');
  }
}
