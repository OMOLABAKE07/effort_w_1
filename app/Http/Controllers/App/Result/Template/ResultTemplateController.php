<?php

namespace App\Http\Controllers\App\Result\Template;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Cookie;
use App\Tenant\Result\ResultTemplate;

class ResultTemplateController extends Controller
{
    private $subschool_id;

    public function __construct()
    {
        $this->subschool_id = Cookie::get('current_sub_school');
    }
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function student_template_two()
    {
        return Inertia::render('App/Result/Template/Index2');
    }
    public function student_template_one()
    {
        return Inertia::render('App/Result/Template/Index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function set_template(Request $request)
    {
        $ses_term = getActiveTerm($this->subschool_id);
// dd($request->input('div_id'));
        //
    //    $template = ResultTemplate::where('sub_school_id', $this->subschool_id);
    // //    dd($request->input('sample'));
    //    $template->update([
    //        'result_sample' => $request->input('sample')
    //    ]);

        $template = ResultTemplate::firstorNew([
            'sub_school_id'=>$this->subschool_id,
            'session_term_id'=>$ses_term->id,
            'division_id'=>$request->input('div_id')
        ]);
        $template->result_sample = $request->input('sample');
        $template->save();

       activity()->log("Set result template to ".$request->input('sample'));
       return true;
    }

    
    /**
     *Function to edit ca report
     */
    public function enable_ca_report(Request $request)
    {
        //
       $template = ResultTemplate::where('sub_school_id', $this->subschool_id);

       if($request->input('value') == false){
            $template->update([
                'enable_ca_report' => 'no'
            ]);
            activity()->log("Disable C.A report sheet");
       }
       elseif($request->input('value') == true){
            $template->update([
                'enable_ca_report' => 'yes'
            ]);
            activity()->log("Enabled C.A report sheet");
       }

       return true;
    }

     /**
     *FUnction to get result templates for a speicif subschoolid
     */
    public function get_template(Request $request)
    {
        $ses_term = getActiveTerm($this->subschool_id);

       $template = ResultTemplate::where(['sub_school_id'=> $this->subschool_id, 'session_term_id'=> $ses_term->id, 'division_id'=>$request->input('div_id')])->first();

       return $template;
    }

}
