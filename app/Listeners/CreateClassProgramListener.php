<?php

namespace App\Listeners;

use App\Events\DivisionCreated;
use App\Tenant\Classes;
use App\Tenant\Programme;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CreateClassProgramListener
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
    public function handle(DivisionCreated $event)
    {

        $datas = [
            ['prog_name' => 'Creche', 'prog_code' => 'CRE', 'status' => 'active', 'type' => "CRE"],
            ['prog_name' => 'Kindergarten', 'prog_code' => 'KG', 'status' => 'active', 'type' => "KG"],
            ['prog_name' => 'Nursery', 'prog_code' => 'NUR', 'status' => 'active', 'type' => "NUR"],
            ['prog_name' => 'Primary', 'prog_code' => 'PRY', 'status' => 'active', 'type' => "PRY"],
            ['prog_name' => 'Junior Secondary', 'prog_code' => 'JSS', 'status' => 'active', 'type' => "JSS"],
            ['prog_name' => 'Senior Secondary Science', 'prog_code' => 'SSS_SCIENCE', 'status' => 'active', 'type' => "SSS"],
            ['prog_name' => 'Senior Secondary Humanities', 'prog_code' => 'SSS_HUMANITIES', 'status' => 'active', 'type' => "SSS"],
            ['prog_name' => 'Senior Secondary Business', 'prog_code' => 'SSS_BUSINESS', 'status' => 'active', 'type' => "SSS"],
            ['prog_name' => 'Senior Secondary Technology', 'prog_code' => 'SSS_TECHNOLOGY', 'status' => 'active', 'type' => "SSS"]
        ];

        $classes = [
            ['class_name' => 'CRECHE1', 'order' => 1, 'prog_code' => 'CRE', 'status' => 'active'],
            ['class_name' => 'CRECHE2', 'order' => 2, 'prog_code' => 'CRE', 'status' => 'active'],
            ['class_name' => 'KG1', 'order' => 3, 'prog_code' => 'KG', 'status' => 'active'],
            ['class_name' => 'KG2', 'order' => 4, 'prog_code' => 'KG', 'status' => 'active'],
            ['class_name' => 'NUR1', 'order' => 5, 'prog_code' => 'NUR', 'status' => 'active'],
            ['class_name' => 'NUR2', 'order' => 6, 'prog_code' => 'NUR', 'status' => 'active'],
            ['class_name' => 'PRY1', 'order' => 7, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'PRY2', 'order' => 8, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'PRY3', 'order' => 9, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'PRY4', 'order' => 10, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'PRY5', 'order' => 11, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'PRY6', 'order' => 12, 'prog_code' => 'PRY', 'status' => 'active'],
            ['class_name' => 'JSS1', 'order' => 1, 'prog_code' => 'JSS', 'status' => 'active'],
            ['class_name' => 'JSS2', 'order' => 2, 'prog_code' => 'JSS', 'status' => 'active'],
            ['class_name' => 'JSS3', 'order' => 3, 'prog_code' => 'JSS', 'status' => 'active'],
            ['class_name' => 'SSS1', 'order' => 4, 'prog_code' => 'SSS', 'status' => 'active'],
            ['class_name' => 'SSS2', 'order' => 5, 'prog_code' => 'SSS', 'status' => 'active'],
            ['class_name' => 'SSS3', 'order' => 6, 'prog_code' => 'SSS', 'status' => 'active'],
        ];

        $divProg = [];
        $divClass = [];

        if ($event->division->div_code == 'CRE') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'CRE';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'CRE';
            });
        }

        if ($event->division->div_code == 'KG') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'KG';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'KG';
            });
        }

        if ($event->division->div_code == 'NUR') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'NUR';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'NUR';
            });
        }

        if ($event->division->div_code == 'PRY') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'PRY';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'PRY';
            });
        }

        if ($event->division->div_code == 'JSS') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'JSS';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'JSS';
            });
        }

        if ($event->division->div_code == 'SSS') {
            $divProg = array_filter($datas, function ($data) {
                return $data['type'] == 'SSS';
            });
            $divClass = array_filter($classes, function ($class) {
                return $class['prog_code'] == 'SSS';
            });
        }

        // create class
        $count = 1;
        foreach ($divClass as $value) {
            Classes::firstOrCreate([
                'class_name' => $value['class_name']
            ],
            [
                'division_id' => $event->division->id,
                'order' => $value['order'],
                'status' => $value['status']
            ]);
        }

        // create program
        foreach ($divProg as $value) {
            $progCreate = Programme::firstOrCreate([
                'prog_name' => $value['prog_name'],
                'prog_code' => $value['prog_code'],
            ],
            [
                'division_id' => $event->division->id,
                'status' => $value['status'],
            ]);

            $program_class = array_filter($divClass, function ($divisionClass) use ($progCreate) {
                return substr($progCreate->prog_code, 0, 3) == $divisionClass['prog_code'];
            });

            $insert_prog_class = Classes::where('division_id', $progCreate->division_id)
                ->whereIn('class_name', array_column($program_class, 'class_name'))->get();

            $progCreate->classes()->attach($insert_prog_class);
        }
    }
}
