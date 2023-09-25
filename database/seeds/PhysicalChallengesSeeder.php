<?php

use App\PhysicalChallenge;
use Illuminate\Database\Seeder;

class PhysicalChallengesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $physical_challenges = array(
            array(
                'id' => 1,
                'name' => "Visually Challenged",
                'status' =>  'active'
            ),
            array(
                'id' => 2,
                'name' => "Intellectually Challenged",
                'status' =>  'active'
            ),
            array(
                'id' => 3,
                'name' => "Mobility Restricted",
                'status' =>  'active'
            ),
            array(
                'id' => 4,
                'name' => "Behavioural Disorder",
                'status' =>  'active'
            ),
            array(
                'id' => 5,
                'name' => "Hearing/Auditory Challenged",
                'status' =>  'active'
            ),
            array(
                'id' => 6,
                'name' => "Learning Disability",
                'status' =>  'active'
            ),
            array(
                'id' => 7,
                'name' => "Speech Challenged",
                'status' =>  'active'
            ),
            array(
                'id' => 8,
                'name' => "Albinism",
                'status' =>  'active'
            ),
            array(
                'id' => 9,
                'name' => "Others",
                'status' =>  'active'
            )
        );


        foreach ($physical_challenges as $value) {
            $user = PhysicalChallenge::updateOrCreate($value);
        }
    }
}
