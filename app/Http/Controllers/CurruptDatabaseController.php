<?php

namespace App\Http\Controllers;

use App\Tenant;
use App\Tenant\User;
use App\Session;
use App\Subscription;
use App\Tenant\Bursary\BursaryPaymentTransaction;
use App\Tenant\Bursary\BursarySchedule;
use App\Tenant\BursaryInvoice;
use App\Tenant\Result\ResultGrade;
use App\Tenant\School;
use App\Tenant\SessionTerm;
use App\Tenant\Stage;
use App\Tenant\StudentRegistration;
use App\Tenant\SubSchool;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

class CurruptDatabaseController extends Controller
{
    public function doAction()
    {
        $tot = 0;
        Tenant::chunk(100, function ($tenants) use ($tot) {
            foreach ($tenants as $tenant) {
                $tenant->run(function () use ($tot) {
                    // DB::statement("
                    // START TRANSACTION;
                    //     RENAME TABLE `student_registrations_new` TO `student_registrations`;
                    // COMMIT;
                    // ");

                    DB::statement("
                    START TRANSACTION;
                        ALTER TABLE `subject_group_results` DROP FOREIGN KEY `subject_group_results_student_reg_id_foreign`;
                        ALTER TABLE `subject_group_results` ADD  CONSTRAINT `subject_group_results_student_reg_id_foreign` 
                        FOREIGN KEY (`student_reg_id`) REFERENCES `student_registrations`(`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;
                        
                    COMMIT;
                    ");
                    // DB::statement("
                    // SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
                    // SET AUTOCOMMIT = 0;
                    // START TRANSACTION;
                    // SET time_zone = '+00:00';

                    // RENAME TABLE `student_registrations` TO `student_registrations_old`;

                    // CREATE TABLE `student_registrations_new` (
                    //     `id` bigint UNSIGNED NOT NULL,
                    //     `user_id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
                    //     `study_mod_id` bigint UNSIGNED NOT NULL,
                    //     `session_term_id` bigint UNSIGNED NOT NULL,
                    //     `curriculum_id` bigint UNSIGNED NOT NULL,
                    //     `programme_id` bigint UNSIGNED NOT NULL,
                    //     `bursary_payment_category_id` bigint UNSIGNED NOT NULL,
                    //     `class_description_id` bigint UNSIGNED NOT NULL,
                    //     `created_at` timestamp NULL DEFAULT NULL,
                    //     `updated_at` timestamp NULL DEFAULT NULL,
                    //     `promotion_recommendation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                    //     `total_score` double(8,2) DEFAULT NULL,
                    //     `student_average` double(8,2) DEFAULT NULL,
                    //     `overall_class_position` bigint DEFAULT NULL,
                    //     `overall_arm_position` bigint DEFAULT NULL,
                    //     `subjects_taken` bigint DEFAULT NULL,
                    //     `class_teachers_comment` text COLLATE utf8mb4_unicode_ci,
                    //     `hos_comment` text COLLATE utf8mb4_unicode_ci,
                    //     `obtained_point` double(8,2) DEFAULT NULL,
                    //     `obtainable_point` double(8,2) DEFAULT NULL,
                    //     `all_term_total_score` double(8,2) DEFAULT NULL,
                    //     `first_term_average` double(8,2) DEFAULT NULL,
                    //     `second_term_average` double(8,2) DEFAULT NULL,
                    //     `third_term_average` double(8,2) DEFAULT NULL,
                    //     `all_term_average` double(8,2) DEFAULT NULL,
                    //     `all_term_obtained_point` double(8,2) DEFAULT NULL,
                    //     `all_term_overall_arm_position` bigint DEFAULT NULL,
                    //     `all_term_overall_class_position` bigint DEFAULT NULL,
                    //     `sync_status` enum('yes','no') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'no'
                    //     ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


                    //     ALTER TABLE `student_registrations_new`
                    //     ADD PRIMARY KEY (`id`),
                    //     ADD UNIQUE KEY `unique_usr_stu_cu_prcl` (`user_id`,`study_mod_id`,`session_term_id`,`curriculum_id`,`programme_id`,`class_description_id`),
                    //     ADD KEY `student_registrations_new_study_mod_id_foreign` (`study_mod_id`),
                    //     ADD KEY `student_registrations_new_session_term_id_foreign` (`session_term_id`),
                    //     ADD KEY `student_registrations_new_curriculum_id_foreign` (`curriculum_id`),
                    //     ADD KEY `student_registrations_new_programme_id_foreign` (`programme_id`),
                    //     ADD KEY `student_registrations_new_bursary_payment_category_id_foreign` (`bursary_payment_category_id`),
                    //     ADD KEY `student_registrations_new_class_description_id_foreign` (`class_description_id`);


                    //     ALTER TABLE `student_registrations_new`
                    //         MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;


                    //     ALTER TABLE `student_registrations_new`
                    //         ADD CONSTRAINT `student_registrations_new_bursary_payment_category_id_foreign` FOREIGN KEY (`bursary_payment_category_id`) REFERENCES `bursary_payment_categories` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_class_description_id_foreign` FOREIGN KEY (`class_description_id`) REFERENCES `class_descriptions` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_curriculum_id_foreign` FOREIGN KEY (`curriculum_id`) REFERENCES `curriculums` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_programme_id_foreign` FOREIGN KEY (`programme_id`) REFERENCES `programmes` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_session_term_id_foreign` FOREIGN KEY (`session_term_id`) REFERENCES `session_terms` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_study_mod_id_foreign` FOREIGN KEY (`study_mod_id`) REFERENCES `studymodes` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT,
                    //         ADD CONSTRAINT `student_registrations_new_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE RESTRICT;


                    //     INSERT IGNORE INTO student_registrations_new (SELECT * FROM student_registrations_old);
                    // COMMIT;");
                    $tot += 1;
                });
            }
        });

        return response()->json(['success' => "Student Registrations Table Renamed Successfully=={$tot}"]);
    }

    public function get_tenant_login_email($url)
    {
        $tenant = Tenant::where('id', $url)->first();
        $tenant->run(function () {
            $users = User::without(['lgas', 'staff', 'student', 'guardian'])->where('is_admin', 2)->get()->toArray();
            dd($users);
        });
    }

    public function reset_tenant_login_password($url)
    {
        $tenant = Tenant::where('id', $url)->first();
        $tenant->run(function () {
            $user = User::without(['lgas', 'staff', 'student', 'guardian'])->where('is_admin', 2)->first();
            $user->update([
                'password' => bcrypt(12345)
            ]);

            dd('Password reset to 12345 successfully. Email is ' . $user->email);
        });
    }

    public function resolve_school_structure($url, $type = null)
    {
        $tenant = Tenant::where('id', $url)->first();
        $session_id = Session::where(['status' => 'active', 'is_current' => 'yes'])->first()->id;
        $subscription = Subscription::where(['tenant_id' => $url, 'session_id' => $session_id])->update([
            'status' => 'pending'
        ]);

        if ($type) {
            $tenant->update([
                'school_type' => $type
            ]);
        }

        $tenant->run(function () {
            $resolve = Stage::select('*')->update([
                "stage1" => "0",
                "stage2" => "0",
                "stage3" => "0",
                "stage4" => "0",
                "stage5" => "0",
                "stage6" => "0",
                "stage7" => "0",
                "status" => "pending"
            ]);
        });
        return "School structure resolved successfully";
    }

    public function import_grade_from_previous_terms($url = null)
    {
        $tenant = Tenant::select('*')->where('is_imported', 'no');

        if ($url) {
            $tenant->where('id', $url);
        }

        $tenants = $tenant->get();
        if (count($tenants) > 0) {
            try {
                DB::beginTransaction();
                foreach ($tenants as $t) {
                    tenancy()->initialize($t->id);
                    $sub_schools = SubSchool::join('schools as sch', 'sch.id', 'sub_schools.school_id')
                        ->select('sub_schools.id')
                        ->where('sch.sch_title', $t->id)->get();
                    foreach ($sub_schools as $sub_sch) {
                        $active_sess_term = getActiveTerm($sub_sch->id)->id;
                        $prev_ses_term = getPreviousSessionTerm($active_sess_term, $sub_sch->id);
                        if ($prev_ses_term != null) {
                            DB::table('result_grades as rg')->where('rg.session_term_id', $prev_ses_term->id)
                                ->orderBy('rg.id')
                                ->chunk(100, function ($grades) use ($active_sess_term) {
                                    foreach ($grades as $grad) {
                                        $result_grades = ResultGrade::firstOrNew(
                                            [
                                                'session_term_id' => $active_sess_term,
                                                'division_id' => $grad->division_id,
                                                'grade' => $grad->grade,
                                                'min_score' => $grad->min_score,
                                                'max_score' => $grad->max_score,
                                                'remark' => $grad->remark,
                                                'status' => $grad->status,
                                                'point' => $grad->point
                                            ]
                                        );
                                        $result_grades->save();
                                    }
                                });
                        }
                    }
                    Tenant::where('id', $t->id)->update([
                        'is_imported' => 'yes'
                    ]);
                }
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Result Grade import successful',
                ]);
            } catch (\Throwable $th) {
                return response()->json([
                    'status' => 'error',
                    'message' => $th->getMessage()
                ]);
            }
        }
    }

    public function populate_student_invoice($tenant_id)
    {
        try {
            $tenant = Tenant::where('id', $tenant_id)->first();
            if (!$tenant) {
                dd("School with the id " . $tenant_id . " not found");
            }

            tenancy()->initialize($tenant_id);
            DB::beginTransaction();


            StudentRegistration::join('class_descriptions as cd', 'cd.id', 'student_registrations.class_description_id')
                ->join('program_class as pc', 'pc.id', 'cd.program_class_id')
                ->select(
                    'user_id',
                    'programme_id',
                    'class_description_id',
                    'session_term_id',
                    'bursary_payment_category_id',
                    'pc.class_id'
                )
                ->where('invoice_generated', 'no')
                ->chunk(100, function ($students) {
                    foreach ($students as $student) {
                        $randomInvoiceNumber = rand(10000000, 99999999);
                        $compulsory_schedules = BursarySchedule::where([
                            'session_term_id' => $student->session_term_id,
                            'class_id' => $student->class_id,
                            'bursary_payment_category_id' => $student->bursary_payment_category_id,
                            'status' => 'active'
                        ])
                            ->whereHas('paymentname', function ($q) {
                                $q->where('pay_option', 'COMPULSORY');
                            })
                            ->withCount(['paytransactions' => function ($transaction) use ($student) {
                                $transaction->where([
                                    'session_term_id' => $student->session_term_id,
                                    'user_id' => $student->user_id,
                                    'status' =>  'APPROVED'
                                ])->select(DB::raw('sum(amount_paid)'));
                            }])->get()->toArray();

                        $optional_schedules = BursarySchedule::where([
                            'session_term_id' => $student->session_term_id,
                            'class_id' => $student->class_id,
                            'bursary_payment_category_id' => $student->bursary_payment_category_id,
                            'status' => 'active'
                        ])
                            ->whereHas('paymentname', function ($q) {
                                $q->where('pay_option', 'OPTIONAL');
                            })
                            ->whereHas('paytransactions', function ($transaction) use ($student) {
                                $transaction->where([
                                    'session_term_id' => $student->session_term_id,
                                    'user_id' => $student->user_id,
                                    // 'status' =>  'APPROVED'
                                ]);
                            })
                            ->withCount(['paytransactions' => function ($transaction) use ($student) {
                                $transaction->where([
                                    'session_term_id' => $student->session_term_id,
                                    'user_id' => $student->user_id,
                                    'status' =>  'APPROVED'
                                ])->select(DB::raw('sum(amount_paid)'));
                            }])->get()->toArray();
                        $schedules = array_merge($compulsory_schedules,  $optional_schedules);

                        foreach ($schedules as $schedule) {
                            $bursaryInvoice = BursaryInvoice::firstOrNew([
                                'user_id' => $student->user_id,
                                'session_term_id' => $student->session_term_id,
                                'bursary_schedule_id' => $schedule['id'],
                                'invoice_number' =>  $randomInvoiceNumber
                            ]);
                            $bursaryInvoice->schedule_amount = $schedule['amount'];
                            $bursaryInvoice->paid_amount = $schedule['paytransactions_count'];
                            $bursaryInvoice->balance = $schedule['amount'] - ($schedule['paytransactions_count'] > $schedule['amount'] ? $schedule['amount'] : $schedule['paytransactions_count']);
                            $bursaryInvoice->status = $bursaryInvoice->balance == 0 ? 'complete' : 'incomplete';

                            // Save the bursary invoice
                            $bursaryInvoice->save();
                        }
                        StudentRegistration::where(['user_id' => $student->user_id, 'session_term_id' => $student->session_term_id])
                            ->update(['invoice_generated' => 'yes']);
                    }
                });
            DB::commit();

            dd("Invoice generated successfully");
        } catch (\Throwable $th) {
            dd($th->getMessage());
        }
    }


    public function uploadAnalytics(Request $request)
    {
        $tenantId = $request->input('id');

        tenancy()->initialize($tenantId);

        $all_sub_school = SubSchool::all();

        foreach ($all_sub_school as $subsch) {
            $all_sess_term = SessionTerm::where('sub_school_id', $subsch->id)->get();
            foreach ($all_sess_term as $sess_term) {
                studentAnalyticsReport($sess_term, $subsch->id);
                teacherAnalyticsReport($sess_term, $subsch->id);
                parentAnalyticsreport($sess_term, $subsch->id);
            }
        }

        return response()->json(['message' => 'Analytics published successfully']);
    }

    public function updateBursaryPayment(Request $request, $bulk_order_id)
    {

        $school_url = $request->getHost();
        $school_abbrv = explode('.', $school_url)[0];
        $tenant = tenant::find($school_abbrv);
        tenancy()->initialize($tenant);
        $data = $request->getContent();


        $transaction = BursaryPaymentTransaction::where('bulk_orderid', $bulk_order_id)->get();

        // return;
        foreach ($transaction as $key => $transaction) {

            $transaction->status = "APPROVED";

            UpdateInvoicePayment($transaction->user_id, $transaction->bursary_schedule_id, $transaction->amount_paid);

            $transaction->save();

            activity()
                ->withProperties($transaction)->log($transaction->status . ' transaction created for ' . $transaction->description);
        }

        return response()->json(['message' => 'Transaction Updated Successfully']);
    }
}
