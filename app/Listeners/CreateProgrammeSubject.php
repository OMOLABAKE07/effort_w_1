<?php

namespace App\Listeners;

use App\Events\ProgramCreated;
use App\ProgrammeSubject;
use App\Subject as AppSubject;
use App\Tenant\Programme;
use App\Tenant\ProgrammeSubject as TenantProgrammeSubject;
use App\Tenant\Subject;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;

class CreateProgrammeSubject
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object  $event
     * @return void
     */
    public function handle(ProgramCreated $event)
    {
        $progid = $event->programme->id;
// return($event);
        // $prog = explode(' ', $event->programme->prog_name);
        // $progname  = end($prog);

        // if (strtoupper($prog[0]) == 'JUNIOR')
        //     $progname = 'JUNIOR SECONDARY';

        $prog_code = $event->programme->prog_code;

        //$subjects = collect($this->getSubject());
        $filter =  Subject::where('prog_code', strtoupper($prog_code))->get();

        //$filter = collect($subjects->where('dept_type', strtoupper($prog_code))->all());

        $filter->each(function ($item, $key) use ($progid) { 
            $data = [
                'programme_id' => $progid,
                'subject_id' => $item['id'],
                'status' => 'compulsory',
                'unit' => '2',
                'pass_mark' => '50'
            ];
            TenantProgrammeSubject::create($data);     
        });
        return true;
    }


    public function getSubjectId($subject_code)
    {


        $subject = Subject::join('curriculums', 'subjects.curriculum_id', '=', 'curriculums.id')
            ->where('subjects.subject_code', $subject_code)
            ->where('curriculums.sub_school_id', Cookie::get('current_sub_school'))
            ->select('subjects.id')
            ->first();

        return $subject->id;
    }



    // public function getSubject()
    // {
    //     return array(
    //         array('course_id' => NULL, 'csid' => 'AGRIC', 'csname' => 'AGRICULTURAL SCIENCE', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'AIR/COND', 'csname' => 'Air Conditioning and Refrigeration ', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'ANIMAL HUSB.', 'csname' => 'Animal Husbandry', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'ARAB', 'csname' => 'ARABIC', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'AUTO ELECT', 'csname' => 'Auto Electrical Work', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'AUTO MECH.', 'csname' => 'Auto Mechanical Work', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'AUTO/MECH', 'csname' => 'COMPUTER', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'AUTO/MECH. 2', 'csname' => 'AUTO/MECH. 2', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'B/TECH', 'csname' => 'BASIC SCIENCE AND TECHNOLOGY', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'BIO', 'csname' => 'BIOLOGY', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'BRICK LAYING', 'csname' => 'Block Laying, Brick Laying and Concrete Work', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'CATERING', 'csname' => 'Catering Craft Practice', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'CHM', 'csname' => 'CHEMISTRY', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'CHM', 'csname' => 'CHEMISTRY', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'COM', 'csname' => 'Computer studies', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'COM/SCI', 'csname' => 'COMPUTER STUDIES', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'COMM', 'csname' => 'COMMERCE', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'CONV', 'csname' => 'Conversation', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'COST', 'csname' => 'Cosmetology', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'DATA/PROC', 'csname' => 'Data Processing ', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'DATAPROC', 'csname' => 'Data Processing ', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'DYE/BLEACH', 'csname' => 'Dyeing and Bleaching', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'DYE/BLEACH', 'csname' => 'Dyeing and Bleaching', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'ECO', 'csname' => 'ECONOMICS', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'ELECT', 'csname' => 'ELECTRONICS', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'ENW', 'csname' => 'English Work', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'ENW', 'csname' => 'English Work', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'F/MTH', 'csname' => 'FURTHER /MATHS', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'FISHERY', 'csname' => 'Fishery', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'FOOD/NUT', 'csname' => 'FOOD  NUTRITION', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'FOOD/NUT', 'csname' => 'FOOD & NUTRITION', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'FOODNUT', 'csname' => 'FOOD  NUTRITION', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'G./MAKING', 'csname' => 'Garment Making', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'G./MAKING', 'csname' => 'Garment Making', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'G/LANG', 'csname' => 'GERMAN LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'GEO', 'csname' => 'GEOGRAPHY', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'GLANG', 'csname' => 'GERMAN LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'GOVT', 'csname' => 'GOVERNMENT', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'GSM', 'csname' => 'GSM Maintenance and Repairs', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'H/EDU', 'csname' => 'HEALTH EDUCATION', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'H/MGT', 'csname' => 'GSM Maintenance and Repairs', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'HB', 'csname' => 'Health Habit', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'HLTED', 'csname' => 'Health Education', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'IGBO/LANG', 'csname' => 'IGBO LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'IGBOLANG', 'csname' => 'IGBO LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'INS', 'csname' => 'INSURANCE', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'IRK', 'csname' => 'IRK', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'J/N/VAL', 'csname' => 'NATIONAL VALUES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JBST', 'csname' => 'BASIC SCIENCE AND TECHNOLOGY', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JBUS/STD', 'csname' => 'SSS_BUSINESS STUDIES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JC/ART', 'csname' => 'CULTURAL AND CREATIVE ARTS', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JCRS', 'csname' => 'CHRISTIAN RELIGIOUS STUDIES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JENG', 'csname' => 'ENGLISH STUDIES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JFRE', 'csname' => 'FRENCH LANGUAGE', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JHIS', 'csname' => 'HISTORY', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JIRS', 'csname' => 'ISLAMIC RELIGIOUS STUDIES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JMTH', 'csname' => 'MATHEMATICS', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JN/VAL', 'csname' => 'NATIONAL VALUES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JVOS', 'csname' => 'PRE-VOCATIONAL STUDIES', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'JYOR/LANG', 'csname' => 'YORUBA LANGUAGE', 'csunit' => '2', 'dept_type' => 'JSS'),
    //         array('course_id' => NULL, 'csid' => 'KCRS', 'csname' => 'CRS.', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'LIT/ENG', 'csname' => 'LITERATURE-IN-ENGLISH', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'LITENG', 'csname' => 'LITERATURE-IN-ENGLISH', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'MARKETING', 'csname' => 'Marketing', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'MTH', 'csname' => 'PRIMARY MATHEMATICS', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'MTW', 'csname' => 'Mathematics work', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'MTW', 'csname' => 'Mathematics work', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'MUS', 'csname' => 'MUSIC', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'NCRS', 'csname' => 'CRS', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'P', 'csname' => 'Poem', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'P', 'csname' => 'Poem', 'csunit' => '2', 'dept_type' => 'NUR'),
    //         array('course_id' => NULL, 'csid' => 'PAINTING', 'csname' => 'Auto Body Repair and Spray Painting ', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'PC/ART', 'csname' => 'CULTURAL AND CREATIVE ARTS', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'PCP', 'csname' => 'Printing Craft Practice', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'PCRK', 'csname' => 'CRK', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'PENG', 'csname' => 'PRY ENGLISH STUDIES', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'PHIS', 'csname' => 'PRY HISTORY', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'PHY', 'csname' => 'PHYSICS', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'PN/VAL', 'csname' => 'NATIONAL VALUES', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'PVOS', 'csname' => 'PRE-VOCATIONAL STUDIES', 'csunit' => '2', 'dept_type' => 'PRY'),
    //         array('course_id' => NULL, 'csid' => 'RHY', 'csname' => 'Rhymes', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'RK', 'csname' => 'Chrisian Religion Knowledge', 'csunit' => '2', 'dept_type' => 'KG'),
    //         array('course_id' => NULL, 'csid' => 'SCRS', 'csname' => 'CHRISTIAN RELIGIOUS STUDIES', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'SENG', 'csname' => 'ENGLISH LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'SENG', 'csname' => 'ENGLISH LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'SENG', 'csname' => 'ENGLISH LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'SENG', 'csname' => 'ENGLISH LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'SFRE', 'csname' => 'FRENCH LANGUAGE', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'SMTH', 'csname' => 'MATHEMATICS', 'csunit' => '2', 'dept_type' => 'SSS_BUSINESS'),
    //         array('course_id' => NULL, 'csid' => 'SMTH', 'csname' => 'MATHEMATICS', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'SMTH', 'csname' => 'MATHEMATICS', 'csunit' => '2', 'dept_type' => 'SSS_SCIENCE'),
    //         array('course_id' => NULL, 'csid' => 'SMTH', 'csname' => 'MATHEMATICS', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'STORE', 'csname' => 'Store Keeping', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'T/DRAW', 'csname' => 'TECHNICAL DRAWING', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'UPHOL', 'csname' => 'Upholstery', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'V/ART', 'csname' => 'VISUAL ART', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'V/ART', 'csname' => 'VISUAL ART', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'W/WORK', 'csname' => 'Machine Woodworking', 'csunit' => '2', 'dept_type' => 'SSS_HUMANITIES'),
    //         array('course_id' => NULL, 'csid' => 'W/WORK', 'csname' => 'Machine Woodworking', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'WFECP', 'csname' => 'Welding and Fabrication Engineering Craft Practice', 'csunit' => '2', 'dept_type' => 'SSS_TECHNOLOGY'),
    //         array('course_id' => NULL, 'csid' => 'YOR', 'csname' => 'YORUBA LANG', 'csunit' => '2', 'dept_type' => 'PRY')
    //     );
    // }
}
