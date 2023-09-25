<?php

namespace App\Http\Controllers\App;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Tenant\WeekTerm;
use App\Tenant\Week;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cookie;

class WeekTermController extends Controller
{
    private $subschid;

    public function __construct()
    {
        $this->subschid = Cookie::get('current_sub_school');
    }

    /**
     * Method to get active week for the current subschool
     */
    public function activeWeek(){

        if ($this->subschid != null) {
            $activeweek = getActiveWeek($this->subschid);

            if(!empty($activeweek)){
                return $activeweek;  
            }  
        }
              
        
    }
    /**
     * Display a listing of the week term.
     */
    public function getTermWeek()
    {
        //
        $ses_term = getActiveTerm($this->subschid);
        if(!empty($ses_term)) {
        $week_term = Week::leftJoin('week_terms', 'week_terms.week_id', '=', 'weeks.id')
                           ->select(['week_terms.*',
                           'weeks.id as weekid','week_terms.status as wk_status',
                           'week_terms.id as wk_id','weeks.*'])
                            ->where('week_terms.session_term_id',$ses_term->id)->get();
     

        return $week_term;
        }
        else {
            return true;
        }
    }

    /**
     * Method to create a new week if its not existing  and update existing one.
     */
    public function saveWeek(Request $request, $id){
        //////loop through the entries
        foreach ($request->all() as $key => $week) {

            $week_term = WeekTerm::firstOrNew(array('week_id'=>$week['id'],'session_term_id'=>$id));

            $week_term->start_date = $week['start_date'];
            $week_term->end_date = $week['end_date'];
            $week_term->status = 'active';
            $week_term->save();
        }
        $active_term = getActiveTerm($this->subschid);
        activity()->log('Weeks details for '.$active_term->session->sesname.'-'.$active_term->term->term_name.' was updated');

        return true;
    }
    /**
     * Method to get automatically get the monday and friday of a week
     */
    private function generateWeek($i, $start) {

        $n = ($i-1)*7;
        $start_date = $start->addDays($n); 
        $end_date = strtotime($start_date->format('Y-m-d'). '+ 4 days');
        
        $data = ['start'=>$start_date->format('Y-m-d'), 'end'=>date('Y-m-d',$end_date)];
        return $data;

    }

    /**
     * Automatically save week
    */
    public function autoSaveWeek(Request $request,$id) {
       
        $weeks = [];
        $validatedData = $request->validate([
            'start_date' => 'required'
        ]);
        /**
        *  For loop to pass start and end date of the week into 15 weeks
        */
        for($i=1; $i<=15; $i++) {
            
           $wk_start = new Carbon($request->input('start_date'));
           $monday = $wk_start->startOfWeek();
           array_push($weeks, $this->generateWeek($i,$monday));

        }
        /**
        *  Save the start and end date for each of the 15 weeks that has been pre-processed
        */
        foreach($weeks as $key => $value) {
           $week_term = WeekTerm::firstOrNew(array('week_id'=>$key+1,'session_term_id'=>$id));

           $week_term->start_date = $value['start'];
           $week_term->end_date = $value['end'];
           $week_term->status = 'active';
           $week_term->save();
        }
        
        $active_term = getActiveTerm($this->subschid);
        activity()->log('Automatically generated all weeks for '.$active_term->session->sesname.'-'.$active_term->term->term_name);

        return true; 
    }
            
    /**
     * Manage week status.
     */
    public function manage_status(Request $request)
    {
        return $this->switch_status($request->get('id'), $request->get('status'));
    }

    private function switch_status($id, $status)
    {
        if ($status == 'active') {
            $deactivate = WeekTerm::where('status', 'active')->update(['status' => 'inactive']);
        }
        
        return WeekTerm::where('id', $id)->update(['status' => $status]);
    }
   
}
