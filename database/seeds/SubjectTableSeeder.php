<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('subjects')->insert($this->mySubjects());
    }

    public function mySubjects()
    {
        return
            array(
                array('subject_code' => 'AGRIC', 'subject_name' => 'AGRICULTURAL SCIENCE', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'AIR/COND', 'subject_name' => 'Air Conditioning and Refrigeration ', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ANIMAL HUSB.', 'subject_name' => 'Animal Husbandry', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ARAB', 'subject_name' => 'ARABIC', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'AUTO ELECT', 'subject_name' => 'Auto Electrical Work', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'AUTO MECH.', 'subject_name' => 'Auto Mechanical Work', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'AUTO/MECH', 'subject_name' => 'COMPUTER', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'AUTO/MECH. 2', 'subject_name' => 'AUTO/MECH. 2', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'B/TECH', 'subject_name' => 'BASIC SCIENCE AND TECHNOLOGY', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'BIO', 'subject_name' => 'BIOLOGY', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'BRICK LAYING', 'subject_name' => 'Block Laying, Brick Laying and Concrete Work', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'CATERING', 'subject_name' => 'Catering Craft Practice', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'CHM', 'subject_name' => 'CHEMISTRY', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'CHM', 'subject_name' => 'CHEMISTRY', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'COM', 'subject_name' => 'Computer studies', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'COM/SCI', 'subject_name' => 'COMPUTER STUDIES', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'COMM', 'subject_name' => 'COMMERCE', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'CONV', 'subject_name' => 'Conversation', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'COST', 'subject_name' => 'Cosmetology', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'DATA/PROC', 'subject_name' => 'Data Processing ', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'DATAPROC', 'subject_name' => 'Data Processing ', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'DYE/BLEACH', 'subject_name' => 'Dyeing and Bleaching', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'DYE/BLEACH', 'subject_name' => 'Dyeing and Bleaching', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ECO', 'subject_name' => 'ECONOMICS', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ELECT', 'subject_name' => 'ELECTRONICS', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ENW', 'subject_name' => 'English Work', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'ENW', 'subject_name' => 'English Work', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'F/MTH', 'subject_name' => 'FURTHER /MATHS', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'FISHERY', 'subject_name' => 'Fishery', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'FOOD/NUT', 'subject_name' => 'FOOD  NUTRITION', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'FOOD/NUT', 'subject_name' => 'FOOD & NUTRITION', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'FOODNUT', 'subject_name' => 'FOOD  NUTRITION', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'G./MAKING', 'subject_name' => 'Garment Making', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'G./MAKING', 'subject_name' => 'Garment Making', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'G/LANG', 'subject_name' => 'GERMAN LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'GEO', 'subject_name' => 'GEOGRAPHY', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'GLANG', 'subject_name' => 'GERMAN LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'GOVT', 'subject_name' => 'GOVERNMENT', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'GSM', 'subject_name' => 'GSM Maintenance and Repairs', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'H/EDU', 'subject_name' => 'HEALTH EDUCATION', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'H/MGT', 'subject_name' => 'GSM Maintenance and Repairs', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'HB', 'subject_name' => 'Health Habit', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'HLTED', 'subject_name' => 'Health Education', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'IGBO/LANG', 'subject_name' => 'IGBO LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'IGBOLANG', 'subject_name' => 'IGBO LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'INS', 'subject_name' => 'INSURANCE', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'IRK', 'subject_name' => 'IRK', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'J/N/VAL', 'subject_name' => 'NATIONAL VALUES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JBST', 'subject_name' => 'BASIC SCIENCE AND TECHNOLOGY', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JBUS/STD', 'subject_name' => 'BUSINESS STUDIES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JC/ART', 'subject_name' => 'CULTURAL AND CREATIVE ARTS', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JCRS', 'subject_name' => 'CHRISTIAN RELIGIOUS STUDIES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JENG', 'subject_name' => 'ENGLISH STUDIES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JFRE', 'subject_name' => 'FRENCH LANGUAGE', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JHIS', 'subject_name' => 'HISTORY', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JIRS', 'subject_name' => 'ISLAMIC RELIGIOUS STUDIES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JMTH', 'subject_name' => 'MATHEMATICS', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JN/VAL', 'subject_name' => 'NATIONAL VALUES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JVOS', 'subject_name' => 'PRE-VOCATIONAL STUDIES', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'JYOR/LANG', 'subject_name' => 'YORUBA LANGUAGE', 'sch_type' => 'JSS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'KCRS', 'subject_name' => 'CRS.', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'LIT/ENG', 'subject_name' => 'LITERATURE-IN-ENGLISH', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'LITENG', 'subject_name' => 'LITERATURE-IN-ENGLISH', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'MARKETING', 'subject_name' => 'Marketing', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'MTH', 'subject_name' => 'PRIMARY MATHEMATICS', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'MTW', 'subject_name' => 'Mathematics work', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'MTW', 'subject_name' => 'Mathematics work', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'MUS', 'subject_name' => 'MUSIC', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'NCRS', 'subject_name' => 'CRS', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'P', 'subject_name' => 'Poem', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'P', 'subject_name' => 'Poem', 'sch_type' => 'NUR', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PAINTING', 'subject_name' => 'Auto Body Repair and Spray Painting ', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PC/ART', 'subject_name' => 'CULTURAL AND CREATIVE ARTS', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PCP', 'subject_name' => 'Printing Craft Practice', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PCRK', 'subject_name' => 'CRK', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PENG', 'subject_name' => 'PRY ENGLISH STUDIES', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PHIS', 'subject_name' => 'PRY HISTORY', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PHY', 'subject_name' => 'PHYSICS', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PN/VAL', 'subject_name' => 'NATIONAL VALUES', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'PVOS', 'subject_name' => 'PRE-VOCATIONAL STUDIES', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'RHY', 'subject_name' => 'Rhymes', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'RK', 'subject_name' => 'Chrisian Religion Knowledge', 'sch_type' => 'KG', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SCRS', 'subject_name' => 'CHRISTIAN RELIGIOUS STUDIES', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SENG', 'subject_name' => 'ENGLISH LANGUAGE', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SENG', 'subject_name' => 'ENGLISH LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SENG', 'subject_name' => 'ENGLISH LANGUAGE', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SENG', 'subject_name' => 'ENGLISH LANGUAGE', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SFRE', 'subject_name' => 'FRENCH LANGUAGE', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SMTH', 'subject_name' => 'MATHEMATICS', 'sch_type' => 'SSS_BUSINESS', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SMTH', 'subject_name' => 'MATHEMATICS', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SMTH', 'subject_name' => 'MATHEMATICS', 'sch_type' => 'SSS_SCIENCE', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'SMTH', 'subject_name' => 'MATHEMATICS', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'STORE', 'subject_name' => 'Store Keeping', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'T/DRAW', 'subject_name' => 'TECHNICAL DRAWING', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'UPHOL', 'subject_name' => 'Upholstery', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'V/ART', 'subject_name' => 'VISUAL ART', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'V/ART', 'subject_name' => 'VISUAL ART', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'W/WORK', 'subject_name' => 'Machine Woodworking', 'sch_type' => 'SSS_HUMANITIES', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'W/WORK', 'subject_name' => 'Machine Woodworking', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'WFECP', 'subject_name' => 'Welding and Fabrication Engineering Craft Practice', 'sch_type' => 'SSS_TECHNOLOGY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36'),
                array('subject_code' => 'YOR', 'subject_name' => 'YORUBA LANG', 'sch_type' => 'PRY', 'created_at' => '2020-10-31 04:27:36', 'updated_at' => '2020-10-31 04:27:36')
            );
    }
}
