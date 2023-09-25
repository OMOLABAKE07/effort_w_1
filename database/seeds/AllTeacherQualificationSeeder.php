<?php

use App\EmploymentStatus;
use App\Qualification;
use App\TeacherGrade;
use App\TeacherSpecialization;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AllTeacherQualificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $this->employment_status();
        $this->teachers_qualification();
        $this->teachers_grade();
        $this->specializations(); 
    }

    private function teachers_grade() {
        $array=[
            [
                'id' => 1,
                'name' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => '2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => '3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => '4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => '5',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'name' => '6',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'name' => '7',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'name' => '8',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'name' => '9',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'name' => '10',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 11,
                'name' => '11',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12,
                'name' => '12',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 13,
                'name' => '13',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14,
                'name' => '14',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'name' => '15',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 16,
                'name' => '16',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 17,
                'name' => '17',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ];


        foreach ($array as $value) {
            $user = TeacherGrade::updateOrCreate($value);
        }
    }

    private function teachers_qualification() {
        $array=[
            [
                'id' => 1,
                'name' => 'Below SSCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'SSCE/WASSCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Grade II',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'OND / Diploma',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'NCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'HND',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'name' => 'B.Sc.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'name' => 'B.A',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'name' => 'B.Sc. WITH TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'name' => 'B.A WITH TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 11,
                'name' => 'B.TECH / B.SC ENGINEERING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12,
                'name' => 'B.ED/B.SC(Ed)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 13,
                'name' => 'M.SC',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14,
                'name' => 'M.A',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'name' => 'M.SC WITH TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 16,
                'name' => 'M.A WITH TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 17,
                'name' => 'M.ED',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 18,
                'name' => 'P.HD WITH TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 19,
                'name' => 'P.HD WITHOUT TEACHING QUALIFICATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 20,
                'name' => 'HND with Teaching Qualification',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 21,
                'name' => 'B.Sc WITH PGDE OR NCS BACKGROUND',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 22,
                'name' => 'B.Ed/B.Sc (Ed) (S.T.E.M)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 23,
                'name' => 'B.Ed/B.Sc (Ed) without (S.T.E.M)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];
        
        foreach ($array as $value) {
            $user = Qualification::updateOrCreate($value);
        }
    }

    private function employment_status() {
        $array=[
            [
                'id' => 1,
                'name' => 'Permanent',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'Npower/NTeach',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'Ogun Teach',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'FTS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'PTA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];


        foreach ($array as $value) {
            $user = EmploymentStatus::updateOrCreate($value);
        }
    }

    private function specializations() {
        $array=[
            [
                'id' => 1,
                'name' => 'ACCOUNTANCY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => 'ADULT AND NONE FORMAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => 'AGRICULTURAL AND ENVIRONMENTAL ENGINEERING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => 'AGRICULTURE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 5,
                'name' => 'ANTHROPOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 6,
                'name' => 'ARABIC',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 7,
                'name' => 'ARABIC LANGUAGE AND LITERATURE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 8,
                'name' => 'ARCHEOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 9,
                'name' => 'ARCHEOLOGY COMBINED',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 10,
                'name' => 'AUTOMOBILE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 11,
                'name' => 'BASIC SCIENCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 12,
                'name' => 'BIOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 13,
                'name' => 'BOTANY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 14,
                'name' => 'BUILDING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 15,
                'name' => 'BUSINESS EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 16,
                'name' => 'BUSINESS ADMINISTRATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 17,
                'name' => 'CHEMISTRY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 18,
                'name' => 'CHRISTIAN RELIGIOUS STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 19,
                'name' => 'CLASSICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 20,
                'name' => 'COMMERCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 21,
                'name' => 'COMMUNICATION AND LANGUAGE ARTS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 22,
                'name' => 'COMPUTER SCIENCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 23,
                'name' => 'CULTURAL AND CREATIVE ART',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 24,
                'name' => 'DENTISTRY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 25,
                'name' => 'EARLY CHILDHOOD CARE EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 26,
                'name' => 'ECONOMICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 27,
                'name' => 'EDUCATION MANAGEMENT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 28,
                'name' => 'ELECTRICAL/ELECTRONICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 29,
                'name' => 'ENGLISH LANGUAGE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 30,
                'name' => 'ENGLISH LANGUAGE AND LITERATURE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 31,
                'name' => 'ESTATE MANAGEMENT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 32,
                'name' => 'FINE AND APPLIED ARTS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 33,
                'name' => 'FISHERIES AND WILDLIFE MANAGEMENT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 34,
                'name' => 'FORESTRY RESEARCH MANAGEMENT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 35,
                'name' => 'FRENCH',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 36,
                'name' => 'GENERAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 37,
                'name' => 'GEOGRAPHY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 38,
                'name' => 'GERMAN',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 39,
                'name' => 'GOVERNMENT',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 40,
                'name' => 'GUIDANCE AND COUNSELLING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 41,
                'name' => 'HUASA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 42,
                'name' => 'HEALTH EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 43,
                'name' => 'HISTORY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 44,
                'name' => 'HOME ECONOMICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 45,
                'name' => 'HUMAN KINETICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 46,
                'name' => 'HUMAN NUTRITION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 47,
                'name' => 'IGBO',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 48,
                'name' => 'INDUSTRIAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 49,
                'name' => 'INTEGRATED SCIENCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 50,
                'name' => 'ISLAMIC RELIGIOUS STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 51,
                'name' => 'LAW',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 52,
                'name' => 'LIBRARY STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 53,
                'name' => 'LINGUISTICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 54,
                'name' => 'LINGUISTICS AND AFRICAN STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 55,
                'name' => 'LITERATURE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 56,
                'name' => 'MATHEMATICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 57,
                'name' => 'MARKETING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 58,
                'name' => 'MECHANICAL ENGINEERING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 59,
                'name' => 'MEDICINE AND SURGERY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 60,
                'name' => 'METAL WORK',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 61,
                'name' => 'MICRO BIOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 62,
                'name' => 'MUSIC',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 63,
                'name' => 'OFFICE EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 64,
                'name' => 'OTHER NIGERIAN LANGUAGES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 65,
                'name' => 'PETROLEUM ENGINEERING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 66,
                'name' => 'PHARMACY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 67,
                'name' => 'PHOLOSOPHY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 68,
                'name' => 'PHYSICAL AND HEALTH',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 69,
                'name' => 'PHYSICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 70,
                'name' => 'PHISIOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 71,
                'name' => 'PHISIOTHERAPY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 72,
                'name' => 'POLITICAL SCIENCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 73,
                'name' => 'PRIMARY EDUCATION STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 74,
                'name' => 'PRIMARY SCIENCE',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 75,
                'name' => 'PSYCHOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 76,
                'name' => 'QUANTITY SURVEY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 77,
                'name' => 'RUSSIAN',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 78,
                'name' => 'SECRETIAL STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 79,
                'name' => 'SOCIAL STUDIES',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 80,
                'name' => 'SOCIOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 81,
                'name' => 'SPECIAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 82,
                'name' => 'STATISTICS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 83,
                'name' => 'TEACHER EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 84,
                'name' => 'TECHNICAL DRAWING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 85,
                'name' => 'TECHNICAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 86,
                'name' => 'THEARTRE ARTS',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 87,
                'name' => 'URBAN AND REGIONAL PLANNING',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 88,
                'name' => 'VOCATIONAL EDUCATION',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 89,
                'name' => 'WOODWORK TECHNOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 90,
                'name' => 'YORUBA',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 91,
                'name' => 'ZOOLOGY',
                'created_at' => now(),
                'updated_at' => now(),
            ],

        ];


        foreach ($array as $value) {
            $user = TeacherSpecialization::updateOrCreate($value);
        }
    }
}
