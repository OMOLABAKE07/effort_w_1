<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" v-if="type != 'no-header'"/>
        <div class="card-hover-shadow-2x mb-3 card" v-if="result_data.spa_publish == 'yes' && result_data.head_of_school_publish == 'yes'">
            <div class="alert alert-info text-center mt-5" v-if="paymentMessage != '' && paymentMessage != undefined">
                <span style="font-size: 16px;">{{paymentMessage}}</span>
                <inertia-link :href="'/bursary/payment/info'" class="btn btn-alternate ml-3">Proceed to Pay</inertia-link>
            </div>
            <div v-else>
                <div class="card-header-tab card-header" v-if="type != 'no-header'">
                    <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                    <i class="header-icon pe-7s-cloud-upload icon-gradient bg-amy-crisp"></i>
                    Student Result
                    </div>
                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
                    <!-- <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                        <font-awesome-icon icon="th" />
                        </span>
                            <div>
                                <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="printDemo"
                                >
                                    <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                                    <span>Print Reportsheet</span>
                                </button>
                            </div>
                    </b-dropdown> -->
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item btn-sm btn-alternate"
                            @click="printDemo"
                        >
                            <i class="pe-7s-print icon-gradient bg-grow-early mr-2"></i>
                            <span>Print Reportsheet</span>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <vue-easy-print tableShow ref="easyPrint">
                        <div>
                        <div class="container">
                            <print-header :isVerification="isVerification"  :sub_school_id = sub_school_id :registration_id = "registration_id" />
                                <!-- =============== TITLE AND LOGO ENDS ================= -->

                                <!-- =============== SCHOOL DETAILS ================= -->
                                <h3 class="text-center underline mt-3">
                                    {{result_data.class_name + ' ' +result_data.arm_name+' ( ' +result_data.session_term.session.sesname + ' - ' + result_data.session_term.term.term_name + ' )'}}
                                </h3>
                                <div class="container">
                                    <div class="row">
                                        <div class="col-sm-9 col-8">
                                            <p>STUDENT ID: &nbsp; <b style="font-size: 18px;">{{result_data.users.user_id}}</b></p>
                                        </div>
                                        <div class="col-sm-3 col-4">
                                            <p>CLASS POPULATION: &nbsp; <b style="font-size: 18px;">{{armPopulation}}</b></p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-sm-9 col-8">
                                            <p>STUDENT NAME: &nbsp; <b style="font-size: 18px;">{{result_data.users.lname + ' ' + result_data.users.fname + ' ' + result_data.users.mname}}</b></p>
                                        </div>
                                        <div class="col-sm-3 col-4">
                                            <p>SEX: &nbsp; <b class="text-capitalize" style="font-size: 18px;">{{result_data.users.sex}}</b></p>
                                        </div>
                                    </div>
                                </div>

                                <table class="table table-bordered mt-3 mr-1 ml-1"  style=" margin-bottom:10px;">
                                    <tbody >
                                        <tr>
                                            <td width="10%">Beginning Of Term Weight:</td>
                                            <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.startTermWeight : ''}}</td>
                                            <td width="15%">End Of Term Weight:</td>
                                            <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.endTermWeight : ''}}</td>

                                            <td width="10%">Cleanliness Rating:</td>
                                            <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.cleanliness : ''}}</td>
                                        </tr>
                                        <tr>
                                            <td width="10%">Beginning Of Term Height:</td>
                                            <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.startTermHeight : ''}}</td>

                                            <td width="15%">End Of Term Height:</td>
                                            <td width="10%" style="font-weight:bold;" >{{bmiTable ? bmiTable.endTermHeight : ''}}</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <!-- =============== SCHOOL DETAILS ENDS ================= -->

                                <h3 class="text-center underline performance">PERFORMANCE IN SUBJECTS</h3>

                                <!-- =============== RESULT TABLE PER SUBJECT ================= -->
                                <div class="container">
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th></th>
                                                <th class="th text-center">
                                                    <span class="rotate ">Marks Obtainable</span>
                                                </th>
                                                <th height="50%" class="th text-center" v-for="r in report" :key="r.id">
                                                    <span class="rotate mv">
                                                        {{r.subject.subject_name}}
                                                    </span>
                                                </th>
                                                <template v-if="grouped_subject">
                                                    <th height="50%" class="th text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                        <span class="rotate mv">
                                                            {{grp.subject_name}}
                                                        </span>
                                                    </th>
                                                </template>
                                            </tr>
                                            <!-- <tr>
                                                <th>Attendance (%)</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr> -->
                                            <tr>
                                                <th>Cont. Assess. Scores</th>
                                                <th class="text-center" >{{configuration.ca_max_score}}</th>
                                                <th class="text-center" v-for="r in report" :key="r.id">
                                                    {{r.result.ca_total}}
                                                </th>
                                                <template>
                                                    <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                        {{grp.ca_total}}
                                                    </th>
                                                </template>
                                            </tr>
                                            <tr>
                                                <th>Exam Scores</th>
                                                <th class="text-center">{{configuration.exam_max_score}}</th>
                                                <th class="text-center" v-for="r in report" :key="r.id">
                                                    {{(r.result.exam_score)?roundToWhole(r.result.exam_score):'-'}}
                                                </th>
                                                <template>
                                                    <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                        {{(grp.exam_score)?roundToWhole(grp.exam_score):'-'}}
                                                    </th>
                                                </template>
                                            </tr>
                                            <tr>
                                                <th>Weighted Average</th>
                                                <th class="text-center"> {{configuration.exam_max_score + configuration.ca_max_score}}</th>
                                                <th class="text-center" v-for="r in report" :key="r.id">
                                                    <span :class="{'text-danger':r.result.color}">{{r.result.overall_total ? roundToWhole(r.result.overall_total):'-'}}</span>
                                                </th>
                                                <template>
                                                    <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                        <span :class="{'text-danger':grp.color}">{{grp.overall_total ? roundToWhole(grp.overall_total):'-'}}</span>
                                                    </th>
                                                </template>
                                            </tr>
                                            <template v-if="result_data.session_term.term_id == 3">
                                                <tr>
                                                    <th>1st Term score</th>
                                                    <th class="text-center"> {{configuration.term_percentage == null ? 100 : termHeaders.first_term }} </th>
                                                    <th class="text-center" v-for="r in report" :key="r.id">
                                                        <span :class="{'text-danger':r.result.color}">{{r.result.first_term_score ? roundToWhole(r.result.first_term_score):'-'}}</span>
                                                    </th>
                                                    <template>
                                                        <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <span :class="{'text-danger':grp.color}">{{grp.first_term_score ? roundToWhole(grp.first_term_score):'-'}}</span>
                                                        </th>
                                                    </template>
                                                </tr>
                                                <tr>
                                                    <th>2nd Term score</th>
                                                    <th class="text-center"> {{configuration.term_percentage == null ? 100 : termHeaders.second_term }} </th>
                                                    <th class="text-center" v-for="r in report" :key="r.id">
                                                        <span :class="{'text-danger':r.result.color}">{{r.result.second_term_score ? roundToWhole(r.result.second_term_score):'-'}}</span>
                                                    </th>
                                                    <template>
                                                        <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <span :class="{'text-danger':grp.color}">{{grp.second_term_score ? roundToWhole(grp.second_term_score):'-'}}</span>
                                                        </th>
                                                    </template>
                                                </tr>
                                                <tr>
                                                    <th>3rd Term score</th>
                                                    <th class="text-center"> {{configuration.term_percentage == null ? 100 : termHeaders.third_term }} </th>
                                                    <th class="text-center" v-for="r in report" :key="r.id">
                                                        <span :class="{'text-danger':r.result.color}">{{r.result.third_term_score ? roundToWhole(r.result.third_term_score):'-'}}</span>
                                                    </th>
                                                    <template>
                                                        <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <span :class="{'text-danger':grp.color}">{{grp.third_term_score ? roundToWhole(grp.third_term_score):'-'}}</span>
                                                        </th>
                                                    </template>
                                                </tr>
                                                <tr>
                                                    <th>Weighted Annual Score</th>
                                                    <th class="text-center"> 100 </th>
                                                    <th class="text-center" v-for="r in report" :key="r.id">
                                                        <span :class="{'text-danger':r.result.color}">{{r.result.overall_third_term_total ? roundToWhole(r.result.overall_third_term_total):'-'}}</span>
                                                    </th>
                                                    <template>
                                                        <th class="text-center" v-for="grp in grouped_subject" :key="grp.subject_group_id">
                                                            <span :class="{'text-danger':grp.color}">{{grp.overall_third_term_total ? roundToWhole(grp.overall_third_term_total):'-'}}</span>
                                                        </th>
                                                    </template>
                                                </tr>
                                            </template>
                                            <!-- <tr>
                                                <th>Teachers Signature</th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                                <th></th>
                                            </tr> -->
                                        </table>
                                    </div>

                                    <div class="container">
                                        <div class="row">
                                            <div class="col-md-10 mt-3" v-if="nomenclature == ''">
                                                <p>Class Teachers's Comment: {{result_data.class_teachers_comment}}</p>
                                                <p>Head of School Comment: {{result_data.hos_comment}}</p>
                                            </div>
                                            <div class="col-md-10 mt-3" v-if="nomenclature != ''">
                                                <p>{{teacherNomen}} Comment: {{result_data.class_teachers_comment}}</p>
                                                <p>{{adminNomen}} Comment: {{result_data.hos_comment}}</p>
                                            </div>

                                            <div class="col-md-2">
                                            <!-- Inserting Promotion Status -->
                                                <tr>
                                                    <td v-if="result_data.promotion_recommendation">
                                                        <h6><u> Promotion Status</u></h6>
                                                        <p v-if="result_data.promotion_recommendation=='not promoted'">Not promoted, to repeat {{result_data.class_name}}</p>
                                                        <p v-if="result_data.promotion_recommendation=='promoted on trial'">Promoted on trial to {{nextclassname}}</p>
                                                        <p v-if="result_data.promotion_recommendation=='advised to repeat'">Advised to repeat {{result_data.class_name}}</p>
                                                        <div v-if="result_data.promotion_recommendation=='promoted'">
                                                            <p v-if="nextclassname === 'graduated'"> Graduated</p>
                                                            <p v-else> Promoted to {{nextclassname}}</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <p class="font-weight-bold">No. of times school opened: {{ current.days == null ? 0 : current.days+' times'}} </p>
                                                            <p class="font-weight-bold">Total number of times present: {{ days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present+' times'}} </p>
                                                            <p class="font-weight-bold">Total number of times absent: {{ (current.days == null ? 0 : current.days) - (days_present == 0 ? 0 : current.days && days_present > current.days ? current.days : days_present)+' times'}} </p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- =============== RESULT TABLE PER SUBJECT ENDS ================= -->
                                <!-- =============== SPECIAL REPORT ON AFFECTIVE DOMAIN ================= -->

                                <div class="container mt-3">
                                    <div class="row">
                                        <div class="col-6 affective">
                                            <h3 class="underline text-center">SPECIAL REPORTS ON AFFECTIVE DOMAIN</h3>
                                            <div class="table-responsive">
                                                <table class="table table-bordered">
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th class="text-center">1</th>
                                                        <th class="text-center">2</th>
                                                        <th class="text-center">3</th>
                                                        <th class="text-center">4</th>
                                                        <th class="text-center">5</th>
                                                    </tr>
                                                    <tr v-for="(value,key,index) in psychomotor" :key="key">
                                                        <td class="text-center"> {{index+1}} </td>
                                                        <td>{{key}}</td>
                                                        <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                        <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                    </tr>
                                                </table>
                                            </div>
                                        </div>

                                <!-- =============== SPECIAL REPORT ON AFFECTIVE DOMAIN ================= -->

                                <!-- =============== REPORT ON PSYCHOMOTOR/SKILLS ================= -->

                                        <div class="col-6 psychomotor">
                                            <h3 class="underline text-center">REPORTS ON PSYCHOMOTOR/SKILLS</h3>
                                            <table class="table table-bordered">
                                                <tr>
                                                    <th></th>
                                                    <th> Skills</th>
                                                    <th>1</th>
                                                    <th>2</th>
                                                    <th>3</th>
                                                    <th>4</th>
                                                    <th>5</th>
                                                </tr>
                                                <tr v-for="(value,key,index) in affective" :key="key">
                                                    <td class="text-center"> {{index+1}} </td>
                                                    <td>{{key}}</td>
                                                    <td><span class="fa fa-check" v-if="value == 1"></span></td>
                                                    <td><span class="fa fa-check" v-if="value == 2"></span></td>
                                                    <td><span class="fa fa-check" v-if="value == 3"></span></td>
                                                    <td><span class="fa fa-check" v-if="value == 4"></span></td>
                                                    <td><span class="fa fa-check" v-if="value == 5"></span></td>
                                                </tr>
                                            </table>
                                            <!-- ============== SUMMARY AND RATINGS ================ -->
                                            <div class="container">
                                                <div class="row">
                                                    <div class="col-md-2"> Summary:-</div>
                                                    <div class="col-md-3">Obtainable = </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-md-3">Obtained =</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-md-3 mt-3 underline">Rating</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-4 col-md-3">Excellent</div>
                                                    <div class="col-4 col-md-2">=</div>
                                                    <div class="col-4 col-md-2">5</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-4 col-md-3">Good</div>
                                                    <div class="col-4 col-md-2">=</div>
                                                    <div class="col-4 col-md-2">4</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-4 col-md-3">Average</div>
                                                    <div class="col-4 col-md-2">=</div>
                                                    <div class="col-4 col-md-2">3</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-4 col-md-3">Below Avg.</div>
                                                    <div class="col-4 col-md-2">=</div>
                                                    <div class="col-4 col-md-2">2</div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-2"> </div>
                                                    <div class="col-4 col-md-3">Unsatisfactory</div>
                                                    <div class="col-4 col-md-2">=</div>
                                                    <div class="col-4 col-md-2">1</div>
                                                </div>
                                            </div>
                                            <!-- ============== SUMMARY AND RATINGS ENDS ================ -->
                                        </div>
                                    </div>
                                </div>

                                <!-- =============== REPORT ON PSYCHOMOTOR/SKILLS ================= -->

                                <!-- =============== PHYSICAL DEVELOPMENT & HEALTH ================= -->

                                <div class="container">
                                    <h3 class="underline mt-3 text-center">PHYSICAL DEVELOPMENT & HEALTH</h3>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <tr>
                                                <td colspan=2 class="text-center">HEIGHT</td>
                                                <td colspan=2 class="text-center">WEIGHT</td>
                                                <td class="text-center" rowspan="2">No. of Days Absent Due to illness</td>
                                                <td class="text-center" rowspan="2">Nature of illness</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">Beginning of Term</td>
                                                <td class="text-center">End of Term</td>
                                                <td class="text-center">Beginning of Term</td>
                                                <td class="text-center">End of Term</td>
                                            </tr>
                                            <tr>
                                                <td class="text-center">m</td>
                                                <td class="text-center" >m</td>
                                                <td class="text-center" >Kg</td>
                                                <td class="text-center" >Kg</td>
                                                <td></td>
                                                <td></td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                                <!-- =============== PHYSICAL DEVELOPMENT & HEALTH ENDS ================= -->

                                <!-- =============== CLUBS, YOUTH ORGANIZATIONS, ETC ================= -->
                                <div class="container">
                                    <h3 class="underline mt-3 text-center">CLUBS, YOUTH ORGANIZATIONS, ETC</h3>
                                    <table class="table table-bordered">
                                        <tr>
                                            <td class="text-center">Organization</td>
                                            <td class="text-center" >Office Head</td>
                                            <td class="text-center p-3" >Significant Contributions</td>
                                        </tr>
                                        <tr>
                                            <td ></td>
                                            <td></td>
                                            <td></td>
                                        </tr>
                                    </table>
                                </div>
                                <!-- =============== CLUBS, YOUTH ORGANIZATIONS, ETC ================= -->

                                <!-- =============== TEACHER'S, PRINCIPAL AND PARENT'S COMMENT ================= -->
                                <div class="container mt-5">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <p>Teacher's General Comments: {{result_data.class_teachers_comment}}</p>
                                                        </div>
                                                        <div class="col-md-7">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <p>Signature:</p>
                                                        </div>
                                                        <div class="col-md-7">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <p>Principal's Remarks: {{result_data.hos_comment}}</p>
                                                        </div>
                                                        <div class="col-md-9"></div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <p>Signature/Stamp:</p>
                                                        </div>
                                                        <div class="col-md-7"></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <p>Parent Name:</p>
                                                        </div>
                                                        <div class="col-md-9">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <p>Signature:</p>
                                                        </div>
                                                        <div class="col-md-7">

                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <p>( Please return this card to the school on: {{school_date.closing_date}} )</p>
                                                        </div>
                                                        <div class="col-md-7">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <!-- <p></p> -->
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-4">

                                            <!-- <div class="col-3"> -->
                                                <div v-if="nomenclature != '' && nomenclature[0].signature != null">
                                                    <img :src="nomenclature[0].signature" class="img-fluid" alt="Head of School's Signature" height="100">
                                                </div>
                                                <div style="border-top: 1px solid black; ">
                                                    <p v-if="nomenclature == ''"><b>Head of School's Signature</b></p>
                                                    <p v-if="nomenclature != ''"><b>{{adminNomen}}'s Signature</b></p>
                                                </div>
                                                <div class="mt-4" style="font-size: 14px">
                                                    {{school_date.closing_date}}
                                                </div>
                                                <div style="border-top: 1px solid black; padding: 0px 5px">
                                                    <p><b>Date</b></p>
                                                </div>
                                            <!-- </div> -->
                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </vue-easy-print>
                </div>
            </div>
        </div>
        <div class="row" v-if="type != 'no-header' && (result_data.spa_publish != 'yes' || result_data.head_of_school_publish != 'yes')">
            <div class="col-sm-12" v-if="result_data.spa_publish != 'yes'">
                <div class="alert alert-warning">
                <h3>SPA Approval Notification</h3>
                <p>This Student Report Sheet is not available at the moment due to the fact that the SPA have not approved all the scores</p>
                </div>
            </div>
            <div class="col-sm-12" v-if="result_data.head_of_school_publish != 'yes'">
                <div class="alert alert-warning">
                <h3>HoS Approval Notification</h3>
                <p>This Student Report Sheet is not available at the moment due to the fact that the School Head have not Published all the scores</p>
                </div>
            </div>
        </div>
        <!-- <b-modal id="heightWeight" hide-footer title="Class Teacher's Remarks" class="modal-dialog modal-lg" size="lg">
            <heightWeight :my_modal="this.$bvModal" :regID="user[0].st_reg_id" :user_id="user" :session_term_id="sesterm" :editBmiComment="bmi" :bmiTableComment="bmiTable" @weight-added="getBmiComments()"/>
        </b-modal> -->
    </div>
</template>
<script>

import Pagination from "@/AppLayouts/Components/Pagination";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from '@/components/App/UsersManager/Partials/Statistics';
import PrintHeader from '@/components/App/Result/Template/PrintHeader/PrintHeaderInfo';
import HeaderBox from './HeaderBox';
import vueEasyPrint from "vue-easy-print";
import teachComment from "./TeacherComment";
import admincomment from "./AdminComment";
import heightWeight from "./HeightWeight"


import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    props: ['registration_id', 'type', 'isVerification', 'sub_school_id'],
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "stats": Statistics,
    "header-box": HeaderBox,
    "print-header" : PrintHeader,
    'vue-easy-print' : vueEasyPrint,
    admincomment,
    teachComment,
    heightWeight,

  },
  metaInfo() {
    return {
      title: "EDUTAMS - Student Result"
    };
  },
  mounted(){
    this.getResultData();
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      loading: false,
      ca_scores: {},
      totalMark : 0,
      studentMark : 0,
      studentAverage : 0,
      studentPos : '',
      totalStudentScore: '',
      nomenclature:[],
      teacherNomen:"",
      adminNomen:"",
      max_obtainable_score:'',
      obtained_score:'',
      obtained_third_point:0,
      date:moment().format('DD-MM-YYYY'),
      totalAnnualStudentScore:'',
      termHeaders: '',
      annualStudentAverage: 0,
      nextclassname:'',
      current:{},
      days_present:'',


      tests:{},
      result_data: {},
      grouped_subject: {},
      affective:{},
      psychomotor:{},
      school_date: [],
      armPopulation: null,
      classPopulation: null,
      bmiTable:{},
      weightedAverage: '',
      user: {},
      configuration: {},
      report: {},
      grade: {},
      paymentMessage: '',
      
    }
  },
  methods: {
        async getResultData(){
            this.loading = true;
            const url = this.isVerification == 'yes' ? '/result/client/dossier/verify/student_result/' + this.$page.tenant.id + '/' + this.$page.registration[0].sub_school_id :
                            '/result/client/dossier/student_result'
            await axios.post(url, {registration_id: this.registration_id})
                .then((res) => {
                    if(res.data.status){
                        this.days_present = res.data.days_present;
                        this.current.days = res.data.days_opened;
                        this.result_data = res.data.reportsheet;
                        this.user = res.data.reportsheet.users;
                        this.report = res.data.reportsheet.subjects
                        this.grouped_subject = res.data.grouped_subject_result;
                        this.tests = Object.entries(JSON.parse(res.data.configuration.ca_content));
                        this.affective = res.data.affectives;
                        this.psychomotor = res.data.psychomotors;
                        this.school_date = res.data.set_resumption;
                        this.armPopulation = res.data.class_population;
                        this.classPopulation = res.data.class_populationInDivision;
                        this.bmiTable = res.data.bmi_params;
                        this.weightedAverage = res.data.weighted_average;
                        this.configuration = res.data.configuration;
                        this.grade = res.data.grade;
                        this.paymentMessage = res.data.reportsheet.payment_message
                        this.nomenclature = res.data.nomenclature;
                        this.adminNomen = this.nomenclature[0].position_name;
                        this.teacherNomen = this.nomenclature[1].position_name;

                        if(res.data.configuration.term_percentage != null){
                            this.termHeaders = JSON.parse(res.data.configuration.term_percentage);
                        }

                        this.getnextclass(this.result_data.class_name, this.result_data.division_id)
                    }
                })
                .catch((err) => {
                // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        async getnextclass(classname, divisionId){
            this.loading = true;
            const url = this.isVerification == 'yes' ? '/reportsheet/verify/next-class/' + this.$page.tenant.id + '/' + this.$page.registration[0].sub_school_id :
                            this.$route('result.reportsheet.next_class')
            await axios
                .post(url, {classname:classname, div_id:divisionId})
                .then(res => {
                    this.nextclassname = res.data;
                    this.loading = false;
                })
                .catch(err => {
                    this.loading = false;
                })
        },
        printPage(){
            this.$htmlToPaper('reportCard');
        },
        printDemo(){
            this.$refs.easyPrint.print();
        },
        roundToTwo(num) {
            return +(Math.round(num + "e+2")  + "e-2");
        },
        roundToWhole(num) {
            if(num !== '-'){
                return Math.round(num);
            }else{
                return '-';
            }
        }
    }
}
</script>
<style scoped>
 body{
        font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;
    }
    .mv, .mv1, .mv2{
        left:-35px;
        transform: rotate(-90deg);
        bottom: 42px;
    }
    .size{
        font-size: 14px;
    }
    .mv1{
        bottom: 60px;
    }
    .mv-down, .mv-down-1{
        top: 70px;
        position: absolute;
        left: 30px;
    }
    .mv-down-1{
        left: 6px;
    }
    .ti{
        left:7px;
    }

    .th{
        position: relative;
        white-space: nowrap;
    }
    .td{
        position: relative;
    }
    .underline{
        text-decoration: underline;
    }
    .rotate{
        writing-mode: vertical-rl;
        transform: rotateZ(180deg);
        white-space: nowrap;
        text-align: center;
    }
    @media only screen and (max-width: 526px) {

        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }
    }

    @media only screen and (max-width: 726px) {

        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }
    }
    @media only screen and (max-width: 790px) {

        .la {
            position: absolute;
            right: -30px;
        }
        .ro{
            left:-15px;
            transform: rotate(-90deg);
            bottom: 40px;
        }
        .do{
            text-align: center;
        }

    }

</style>
