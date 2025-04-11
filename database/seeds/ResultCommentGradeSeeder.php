<?php

namespace Database\Seeders;

use App\Tenant\Result\CommentGrade;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResultCommentGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->seedCommentGrades();
    }

    private function seedCommentGrades(){
        $array=[
            [
                'id' => 1,
                'min_score' => '0',
                'max_score' => '10',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'min_score' => '10.01',
                'max_score' => '20',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'min_score' => '20.01',
                'max_score' => '30',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'min_score' => '30.01',
                'max_score' => '40',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'min_score' => '40.01',
                'max_score' => '50',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'min_score' => '50.01',
                'max_score' => '60',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'min_score' => '60.01',
                'max_score' => '70',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'min_score' => '70.01',
                'max_score' => '80',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'min_score' => '80.01',
                'max_score' => '90',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'min_score' => '90.01',
                'max_score' => '100',
                'status' => 'active',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];


        foreach ($array as $value) {
            $user = CommentGrade::updateOrCreate($value);
        }
    }
}
