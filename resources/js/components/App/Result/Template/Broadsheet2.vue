<template>
  <div>
    <transition name="fade" mode="out-in">
      <div class="card">
        <div class="card-header">
          <h4 class="card-title">Result Broadsheet</h4>
          <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                <button class="btn btn-primary" v-if="filters.classId != '' && filters.programme_id != '' && filters.session_term_id != ''" @click="downloadBroadsheet"><span class="fa fa-print mr-2"></span> Export Broadsheet</button>
            </div>
        </div>
        <div class="card-body">
          <!-- Filter section -->
          <div class="row">
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Session Term</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.session_term_id"
                >
                  <option value="">--select--</option>
                  <option
                    v-for="item in session_term"
                    :key="item.id"
                    :value="item.id"
                  >
                    {{ item.session.sesname }} {{ item.term.term_name }}
                  </option>
                </select>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Programme</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.programme_id"
                  @change="getClasses(filters.programme_id); getClassArm()"
                >
                  <option value="">--Select Programme--</option>
                  <option
                    v-for="program in school_programmes"
                    :key="program.id"
                    :value="program.id"
                  >
                    {{ program.prog_name }}
                  </option>
                </select>
              </div>
            </div>

            <!-- <div class="col-md-3 mb-3" v-if="$page.props.is_current_school_head || ($page.props.auth.user.teacher && $page.props.auth.user.teacher.is_school_admin =='yes')" > -->
            <div class="col-md-3 mb-3" >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassesLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.classId"
                  @change="clearArmfilter(); getBroadsheetData()"
                >
                  <option value="">-- Select Class --</option>
                  <option
                    v-for="(cls, index) in classes"
                    :key="index"
                    :value="cls.id"
                  >
                    {{ cls.class_name }}
                  </option>
                </select>
              </div>
            </div>

            <div class="col-md-3 mb-3" v-if="class_arms.length">
              <div class="alert alert-info">
                To add class teachers Comment, Select Class Arm<br/>
                <div class="input-group">
                <div class="input-group-prepend">
                  <span
                    class="input-group-text"
                    v-if="getClassArmLoading == true"
                  >
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                  <span class="input-group-text" v-else>Class Arm</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.class_desc_id"
                  @change="clearClassfilter(); getBroadsheetData()"
                >
                  <option value="">-- Select Arm --</option>
                  <option v-for="cls in class_arms" :key="cls.id" :value="cls.id">
                    {{ cls.class_name }} {{cls.arm_name}}
                  </option>
                </select>
              </div>
              </div>

            </div>

            <div class="col-md-3 mb-3"
              v-if="
                filters.classId != null &&
                filters.programme_id != '' &&
                filters.session_term_id != '' &&
                broadsheet_data.result_publish &&
                broadsheet_data.result_publish.spa_publish == 'yes'
              "
            >
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Performance</span>
                </div>
                <select
                  class="form-control custom-select"
                  v-model="filters.perf_range"
                  @change="getBroadsheetData()"
                >
                  <option value="">-- Select Range --</option>
                  <option value="3">Best 3</option>
                  <option value="5">Best 5</option>
                  <option value="10">Best 10</option>
                  <option value="15">Best 15</option>
                  <option value="20">Best 20</option>
                  <option value="25">Best 25</option>
                  <option value="30">Best 30</option>
                  <option value="50">Best 50</option>
                  <option value="100">Best 100</option>
                </select>
              </div>
            </div>
            <div class="col-md-12 d-lg-flex mb-3">
                <div v-if="broadsheet_data && broadsheet_data.session_term.term.id == 3">
                  <button class="btn btn-focus mr-3" @click="getPromotionList">Recommend Promotion</button>
                  <button v-if="selnextclass.length > 0" class="btn btn-alternate" @click="usePromotionList">Post Recommendation </button>
                </div>
                <div v-if="broadsheet_data && broadsheet_data.result_publish.spa_publish == 'yes'" class="ml-3">
                  <button v-if="filters.class_desc_id > 0"
                    class="btn btn-success mr-3" @click="generateComment('class_teacher')">
                    Generate Comment 
                  </button>
                  <button v-if="userHasPermission('result.edit.vet')"
                    class="btn btn-success"  @click="generateComment('head_of_school')">
                    Generate Comment 
                  </button>
                </div>
            </div>
          </div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <div class="row" v-if="broadsheet_data" :key="render_key">              
              <div class="col-md-12">
                  <div class="card card-body">
                      <div class="row" v-if="broadsheet_data.unsubmited_results.length > 0">
                          <div class="col-md-12">
                              <div class="alert alert-danger">
                                  Error! This Broadsheet is not ready for approval and publishing. The following result are yet to be submitted by the subject teachers;
                                  <ul>
                                      <li v-for="(unsub_res, i) in broadsheet_data.unsubmited_results" :key="i">
                                          {{unsub_res.subject_name}} for {{unsub_res.class_name}}-{{unsub_res.arm_name}}
                                      </li>
                                  </ul>
                              </div>
                          </div>
                      </div>

                      <div class="row" v-if="broadsheet_data.unsubmited_results.length < 1 && filters.class_desc_id < 1" >
                          <!-- <div class="col-md-6" v-if="userHasPermission('result.edit.vet') || $page.props.is_current_school_head"> -->
                          <div class="col-md-6" v-if="userHasPermission('result.edit.vet')">
                              <VueElementLoading :active="spa_action_loading" spinner="line-scale" color="var(--primary)" />
                              <div class="alert alert-info" v-if="broadsheet_data.result_publish.spa_publish != 'yes'">
                                  <h6>SPA Approval Status</h6>
                                  <p>This Broadsheet is Now Ready for Approval</p>
                                  <button class="btn btn-sm btn-primary" @click="spaApprove">Approve this Broadsheet</button>
                              </div>
                              <div class="alert alert-success" v-if="broadsheet_data.result_publish.spa_publish == 'yes' && broadsheet_data.result_publish.head_of_school_publish != 'yes'">
                                  <h6>SPA Approval Status</h6>
                                  <p>This Broadsheet has been APPROVED and awaiting School Head's Final Approval</p>
                                      <!-- <button @click="calculateCummulative()" class="btn btn-dark btn-sm mb-3" v-if="broadsheet_data.session_term.term.id == 3">
                                        Calculate cummulative scores
                                      </button> -->
                                     <div class="alert alert-danger">
                                       Do you want to Reverse the Approval to make Changes to the RESULT? <br/>
                                      <button class="btn btn-sm btn-danger" @click="spaDisapproveEntire">Disapprove Entire Result</button>
                                      <button class="btn btn-sm btn-info" @click="toggleSelectedSubject">{{enable_checker ? 'cancel' : 'Disapprove Selected Result'}}</button> <br/>
                                      <p v-if="enable_checker">
                                          Select the subject you wish to disaprove and click the submit button below <br/>
                                          <button class="btn btn-sm btn-primary" :disabled="filters.checkedSubjects.length < 1 && filters.checkedGroupSubjects.length < 1" @click="spaDisapproveSelective">Submit</button>
                                      </p>
                                  </div>
                              </div>
                            </div>
                          <!-- <div class="col-md-6" v-if="$page.props.is_current_school_head"> -->
                          <div class="col-md-6" v-if="userHasPermission('result.edit.vet')">
                              <VueElementLoading :active="hos_action_loading" spinner="line-scale" color="var(--primary)" />
                              <div class="alert alert-info" v-if="broadsheet_data.result_publish.spa_publish == 'yes' && broadsheet_data.result_publish.head_of_school_publish != 'yes'">
                                  <h6>HoS Approval Status</h6>
                                  <p>This Broadsheet is Now Ready for Final Approval</p>
                                  <button class="btn btn-sm btn-primary" @click="hosApprove">Publish this Broadsheet</button>
                              </div>
                              <div class="alert alert-success" v-if="broadsheet_data.result_publish.spa_publish == 'yes' && broadsheet_data.result_publish.head_of_school_publish == 'yes'">
                                  <h6>HoS Approval Status</h6>
                                  This Broadsheet has been APPROVED/PUBLISHED
                                  <div class="alert alert-danger">
                                     Do you want to Reverse the Final Approval to make Changes to the RESULT? <br/>
                                    <button class="btn btn-sm btn-danger" @click="hosDisapprove">Unpublish this Broadsheet</button>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="row" >
                            <div class="col-md-12">
                                <table class="table table-bordered">
                                    <tr>
                                        <td colspan="2">Name of School</td>
                                        <td class="font-weight-bold" colspan="2">
                                            {{broadsheet_data.sub_school ? broadsheet_data.sub_school.sub_sch_name : broadsheet_data.school.sch_name }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Session</td>
                                        <td class="font-weight-bold">{{broadsheet_data.session_term.session.sesname}}</td>
                                        <td>Term</td>
                                        <td class="font-weight-bold">{{broadsheet_data.session_term.term.term_name}}</td>
                                    </tr>
                                </table>
                                <div >
                                    <VuePerfectScrollbar>
                                    <table class="table table-bordered table-hover">
                                        <tr>
                                            <td rowspan="2" 
                                              style="background-color: #fc9d49; 
                                              color: #ffffff; text-align: center; 
                                              vertical-align: middle; min-width: 400px;"
                                              class="fixed-column"
                                            >Student Info</td>
                                            <td v-for="(subject) in broadsheet_data.subjects" :key="subject.id" colspan="4"
                                                style="background-color: #ffcb15; text-align: center; font-weight: 750">
                                                {{subject.subject_name}}
                                                <input type="checkbox" id="jack" v-if="enable_checker && subject.id" :value="subject.id" v-model="filters.checkedSubjects">
                                                <input type="checkbox" id="jack" v-if="enable_checker && subject.group_id" :value="subject.group_id" v-model="filters.checkedGroupSubjects">
                                            </td>
                                            <td style="background-color: #ffcb15; text-align: center; font-weight: 750" v-if="broadsheet_data.session_term.term.id == 3" colspan="7">
                                                SUMMARY
                                            </td>
                                            <td style="background-color: #ffcb15; text-align: center; font-weight: 750" v-else colspan="4">
                                                SUMMARY
                                            </td>
                                            <td style="background-color: #ffcb15; text-align: center; font-weight: 750" colspan="8" v-if="broadsheet_data.session_term.term.id == 3">
                                                Comment, BMI AND promotion settings
                                            </td>
                                            <td v-else style="background-color: #ffcb15; text-align: center; font-weight: 750" colspan="4"> Comment AND BMI settings</td>
                                        </tr>
                                        <tr>
                                            <template v-for="(subject2, ind) in broadsheet_data.subjects.length">
                                                <td style="background-color: #c3dfe3; vertical-align: middle; font-weight: 700; color: #111111" :key="'l_ca'+ind"><span class="slant">C.A ({{broadsheet_data.subjects[ind].obtainable_ca}})</span></td>
                                                <td style="background-color: #c3dfe3; vertical-align: middle; font-weight: 700; color: #111111" :key="'l_ex'+ind"><span class="slant">EXAM ({{broadsheet_data.subjects[ind].obtainable_exam}})</span></td>
                                                <td style="background-color: #0ca6e8; vertical-align: middle; font-weight: 700; color: #111111" :key="'l_tot'+ind"><span class="slant">TOTAL ({{broadsheet_data.subjects[ind].obtainable_total}})</span></td>
                                                <td style="background-color: #0ca6e8; vertical-align: middle; font-weight: 700; color: #111111" :key="'l_gr'+ind"><span class="slant">GRADE </span></td>
                                            </template>
                                            <template v-if="broadsheet_data.session_term.term.id == 3">
                                                <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">First Term Average score</span></td>
                                                <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Second Term Average score</span></td>
                                                <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Third Term Average Score</span></td>
                                            </template>
                                            <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Cumm. weighted average</span></td>
                                            <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Position</span></td>
                                            <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #ffffff;"><span class="slant">Number of Subject Taken</span></td>
                                            <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Remarks</span></td>
                                            <template v-if="broadsheet_data.session_term.term.id == 3">
                                                <td style="background-color: #ffcb15; vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Recommendation</span></td>
                                                <td style="vertical-align: middle; font-weight: 700; color: #111111"><span class="slant">Promotion Action</span></td>
                                                <td style="background-color: #0ca6e8; vertical-align: middle; font-weight: 700; color: #111111"><span>Next Class</span></td>
                                            </template>
                                            <td style="vertical-align: middle; font-weight: 700; color: #111111">Class Teacher Comment</td>
                                            <td style="vertical-align: middle; font-weight: 700; color: #111111">Head of School Comment</td>
                                            <td style="vertical-align: middle; font-weight: 700; color: #111111">BMI Parameters</td>
                                            <td style="vertical-align: middle; font-weight: 700; color: #111111">Comment Action</td>
                                        </tr>
                                        <tr v-for="(reg_result, index) in broadsheet_data.registrations" :key="index">
                                            <td class="fixed-column">
                                              <div class="widget-content p-0">
                                                <div class="widget-content-wrapper">
                                                  <div class="widget-content-left mr-3">
                                                    <div class="badge badge-secondary">
                                                      {{ index+1 }}
                                                    </div>
                                                  </div>
                                                  <div class="widget-content-left mr-3">
                                                    <img width="42" height="50" 
                                                      :src="reg_result.user ? reg_result.user.image : 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png'" 
                                                      alt="" class="rounded"
                                                    >
                                                  </div> 
                                                  <div class="widget-content-left">
                                                    <div class="widget-heading">
                                                      {{reg_result.user.lname}} {{reg_result.user.fname}} {{reg_result.user.mname}}
                                                    </div> 
                                                    <div class="widget-subheading">
                                                      <span class="text-capitalize">{{reg_result.user?.sex}}</span>
                                                    </div> 
                                                  </div> 
                                                  <div class="widget-content-right">
                                                    <div class="badge badge-danger" v-if="reg_result.user.user_id">
                                                      {{reg_result.user ? reg_result.user.user_id : '-' }}
                                                    </div>
                                                  </div>
                                                </div>
                                              </div>
                                            </td>

                                            <template v-for="(result, idx) in reg_result.results">
                                                <td style="background-color: #b0cbcf; font-weight: 600; color: #333333; vertical-align: middle" :key="'ca_score'+ idx">{{result.score.ca_total}}</td>
                                                <td style="background-color: #b0cbcf; font-weight: 600; color: #333333; vertical-align: middle" :key="'ex_score'+ idx">{{result.score.exam_score}}</td>
                                                <td style="font-weight: 600; color: #333333; vertical-align: middle" :key="'to_score'+ idx">{{result.score.overall_total}}</td>
                                                <td style="font-weight: 600; color: #333333; vertical-align: middle" :key="'grd'+ idx">{{result.score.grade}}</td>
                                            </template>
                                            <template v-if="broadsheet_data.session_term.term.id == 3">
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.first_term_average ? reg_result.first_term_average : '-'}}</td>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.second_term_average ? reg_result.second_term_average : '-'}}</td>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.third_term_average ? reg_result.third_term_average : '-'}}</td>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.all_term_average}}</td>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.all_term_overall_class_position}}</td>
                                            </template>
                                            <template v-else>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.student_average}}</td>
                                                <td style="background-color: #ffcb15; font-weight: 600; color: #333333; vertical-align: middle">{{reg_result.overall_class_position}}</td>
                                            </template>
                                            <td style="background-color: #ffcb15; font-weight: 600; color: #333333; 
                                              vertical-align: middle; cursor: pointer" class="subject-click"
                                              @click="$bvModal.show('registered-courses');setCurrentStudent(reg_result.user, reg_result.session_term_id);"
                                            >
                                              {{reg_result.total_subjects}}
                                            </td>
                                            <td style="font-weight: 600; color: #333333; vertical-align: middle">{{ '-' }}</td>
                                            <template v-if="broadsheet_data.session_term.term.id == 3">
                                                <td :key="promotionRefreshKey"  class="text-capitalize"
                                                    style="font-weight: 600; color: #333333; vertical-align: middle"
                                                >{{reg_result.promotion_recommendation}}</td>
                                                <td :key="promotionRefreshKey2" style="font-weight: 600; color: #333333; vertical-align: middle; cursor:pointer;"
                                                >
                                                    <div :id="'spin'+index" class="mySpin">
                                                        <span class="fa fa-spinner fa-spin fa-2x"></span>
                                                    </div>
                                                    <div :id="'mark'+index">
                                                        <span v-if="reg_result.promotion_recommendation === 'promoted'"> ✔️
                                                        </span>
                                                        <span v-else-if="reg_result.promotion_recommendation === 'graduated'">📛</span>
                                                        <span @click="changePromotionStatus(index, 'not promoted')" v-else-if="reg_result.promotion_recommendation === 'promoted on trial'">🟤</span>
                                                        <span @click="changePromotionStatus(index, 'not promoted')" v-else-if="reg_result.promotion_recommendation === 'advised to repeat'">⭕</span>
                                                        <span v-else :id="`promotion${index}`"> ❌ </span>
                                                        <b-popover
                                                          :target="`promotion${index}`"
                                                          :placement="'bottom'"
                                                          triggers="click focus"
                                                          custom-class="my-popover-class"
                                                        >
                                                          <b-button variant="success" class="mr-3" @click="changePromotionStatus(index, 'promoted on trial')">
                                                            Promote on Trial
                                                          </b-button>
                                                          <b-button variant="danger" @click="changePromotionStatus(index, 'advised to repeat')">
                                                            Advise to Repeat
                                                          </b-button>
                                                        </b-popover>
                                                        <!-- @click="changePromotionStatus(index, 'not promoted')" -->
                                                        <!-- @click="changePromotionStatus(index, 'promoted')" -->
                                                    </div>
                                                </td>
                                                <td style="font-weight: 600; color: #333333; vertical-align: middle; min-width: 170px !important">
                                                    <select v-model="selnextclass[index]" class="form-control custom-select"
                                                        v-if="reg_result.promotion_recommendation === 'promoted' || reg_result.promotion_recommendation === 'promoted on trial'"
                                                    >
                                                        <option v-for="c in nextClass" :key="c.id" :value="c.id">
                                                          {{c.class_name}} {{c.arm_name}} 
                                                          <span 
                                                            v-if="c.prog_name != 'Junior Secondary'">
                                                            ({{ c.prog_name }})
                                                          </span>
                                                        </option>
                                                    </select>
                                                    <span v-else> - </span>
                                                </td>
                                            </template>
                                            <td style="font-weight: 600; color: #333333; vertical-align: middle; min-width: 200px !important">{{reg_result.class_teachers_comment}}</td>
                                            <td style="font-weight: 600; color: #333333; vertical-align: middle; min-width: 200px !important">{{reg_result.hos_comment}}</td>
                                            <td class="bmi" style="font-weight: 600; color: #333333; vertical-align: middle">
                                                <div class="row">
                                                    <div v-if="reg_result.bmi_params.startTermWeight" class="col-6">
                                                        <div class="badge badge-pill mr-5 mb-1 badge-success">Start Term Weight: {{reg_result.bmi_params.startTermWeight}}</div>
                                                    </div>
                                                    <div v-if="reg_result.bmi_params.endTermWeight" class="col-6">
                                                        <div class="badge badge-pill ml-5 mb-1 badge-warning">End Term Weight: {{reg_result.bmi_params.endTermWeight}}</div>
                                                    </div>
                                                    <div v-if="reg_result.bmi_params.startTermHeight" class="col-6">
                                                        <div class="badge badge-pill mr-5 mb-1 badge-info">Start Term Height: {{reg_result.bmi_params.startTermHeight}}</div>
                                                    </div>
                                                    <div v-if="reg_result.bmi_params.endTermHeight" class="col-6">
                                                        <div class="badge badge-pill ml-5 mb-1 badge-danger">Start Term Height: {{reg_result.bmi_params.endTermHeight}}</div>
                                                    </div>
                                                    <div v-if="reg_result.bmi_params.cleanliness" class="col-12">
                                                        <div class="badge badge-pill mb-1 badge-secondary">Cleaningness: {{reg_result.bmi_params.cleanliness}}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <b-dropdown v-if="filters.class_desc_id > 0 || userHasPermission('result.edit.vet')" no-flip text="Add" class="dropdown-menu-rounded" variant="primary">
                                                  <button v-if="filters.class_desc_id > 0" type="button" tabindex="0" class="dropdown-item" @click="setSelectedRegDate(index, reg_result.class_teachers_comment, reg_result.id), $bvModal.show('teachers-comment')">Class Teacher</button>
                                                  <button v-if="userHasPermission('result.edit.vet')" type="button" tabindex="0" class="dropdown-item" @click=" setSelectedRegDate(index, reg_result.hos_comment, reg_result.id), $bvModal.show('hos-comment')">HoS Comment</button>
                                                  <button v-if="filters.class_desc_id > 0" type="button" tabindex="0" class="dropdown-item" @click="setSelectedBmiData(index, reg_result.bmi_params, reg_result.id), $bvModal.show('bmi-params')">Height/Weight</button>
                                                </b-dropdown>
                                            </td>
                                        </tr>

                                    </table>
                                    </VuePerfectScrollbar>
                                </div>
                            </div>
                      </div>
                  </div>
              </div>
          </div>
        </div>

        <!-- class teacher comment modal  -->
        <b-modal id="teachers-comment" hide-footer title="Teacher Comment" >
          <ClassTeacherComment @teacher_comment_added="showClassTeacherAdded"  :my_modal="this.$bvModal" :registration="selected_reg_data" />
        </b-modal>

        <!-- School Head comment modal  -->
        <b-modal id="hos-comment" hide-footer title="School Head Comment" >
          <HosComment @hos_comment_added="showHosAdded"  :my_modal="this.$bvModal" :registration="selected_reg_data" />
        </b-modal>

        <!-- Height and weight Modal-->
        <b-modal id="bmi-params" hide-footer title="BMI parameters">
          <heightWeight :my_modal="this.$bvModal" :registration="selected_bmi_data" @weight-added="showBmiAdded"/>
        </b-modal>

        <!-- view Registered Courses -->
        <b-modal size="lg" id="registered-courses" hide-footer
          :title="'Courses Registered For ' + currentStudent.lname + ' ' + currentStudent.fname + ' ' + currentStudent.mname +
          ' ' + '(' + currentStudent.user_id + ')'"
        >
          <registered-courses @courses-updated="showAdded" :student="currentStudent" :my_modal="this.$bvModal"/>
        </b-modal>
      </div>
    </transition>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import { library } from '@fortawesome/fontawesome-svg-core'
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Spinner from "vue-spinkit";
import ClassTeacherComment from './TeacherComment';
import HosComment from './AdminComment'
import heightWeight from "./HeightWeight"
import RegisteredCourses from "../../StudentsRegistration/Registered-Courses";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)

export default {
  components: {
    PageTitle,
    VuePerfectScrollbar,
    'font-awesome-icon': FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    ClassTeacherComment,
    heightWeight,
    HosComment,
    "registered-courses": RegisteredCourses
  },
  data() {
    return {
    render_key: 0,
      heading: 'Result Broadsheet',
      subheading: '.',
      icon: 'pe-7s-user icon-gradient bg-tempting-azure',

      loading: false,
      editListLoading: false,
      spa_action_loading:false,
      hos_action_loading:false,
      enable_checker: false,
      selected_reg_data :{},
      class_arms: {},

      sesTermAll: [],
      classes: {},
      classDescName: '',
      caType: {},
      allData: {},
      subjects: {},
      school_details: {},
      session_term: {},
      registration: [],
      programmes: {},
      testCount: 0,
      total: 0,
      Avg: 0,
      CAs: {},
      getClassesLoading: false,
      getClassArmLoading: false,
      getSubjectLoading: false,
      editListLoading: false,
      totalArray: [],
      tableRecord: [],
      resultData: [],
      regStudents: { data: [] },
      score: [],
      we_avg: [],
      we_tot_subj: [],
      stud_position: [],
      filters: {
        search: '',
        subjectId: '',
        progId: '',
        ca: '',
        perf_range: '',
        classId: '',
        class_desc_id: '',
        lga: '',
        search: '',
        session_term_id: '',
        class_school_id: '',
        programme_id: '',
        school_type: '',
        school_category: '',

        checkedSubjects: [],
        checkedGroupSubjects: []
      },
      duplicates: {},
      session_term: {},
      currentStudent: {},
      sesTerm: {},
      color_array: ['#c3dfe3', '#c3dfe3', '#0ca6e8', '#0ca6e8'],
      schools: {},
      localGovt: {},
      getSchoolLoading: false,
      school_programmes: {},
      class_school: {},
      //data for performance
      PerformanceRegister: {},
      we_tot_subj_for_per: [],
      we_avg_for_per: [],
      stud_position_for_per: [],
      nextClass: '',
      selnextclass: [],
      testArray: [],
      spa_publish: false,
      hos_approval: null,
      teacher_submit: null,
      activeTerm: {},
      unsubmittedSubjects: [],
      componentKey: 0,
      promotionRefreshKey: 0,
      promotionRefreshKey2: 0,
      currentReg: '',
      broadsheet_data:false,
      loading: false,
      selected_bmi_data: {},
      currentStudent: {}
    }
  },
  methods: {
    generateComment(type){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/generate_comment', 
            {'filter':this.filters, 'reg': this.broadsheet_data.registrations, type:type })
          .then((res) => {
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.getBroadsheetData();
          })
          .catch((err) => {
            swal("Error", err.response.data.message, "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    setCurrentStudent(data, sess_term) {
      this.currentStudent = data;
      this.currentStudent.sess_term_id = sess_term
      this.currentStudent.uuid = data.id
    },
    getSchoolProgrammes() {
        this.loading = true;
        axios
            .post('/result/broadsheet/programme', this.filters)
            .then((res) => {
                this.school_programmes = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.loading = false;
            })
    },
    getSessionTerm() {
      let url = "/sessionterm/subschool";
      axios.get(url).then((res) => {
        this.session_term = res.data.data
        let sessTerm = res.data.data.find(el => el.status == 'active');
        this.activeTerm = sessTerm;
        this.filters.session_term_id = sessTerm.id
      })
    },

    getClasses(id){
        this.filters.class_desc_id = "";
        this.filters.progId = this.filters.programme_id
        this.getClassesLoading = true;
        axios
            .post(this.$route('result.admin.broadsheet.classes'), this.filters)
            .then((res) => {
                this.classes = res.data;
            })
            .catch((err) => {
                swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
                this.getClassesLoading = false;
            });
    },

    getClassArm() {
        this.getClassArmLoading = true
        this.filters.class_desc_id = "";
            axios
                .post(this.$route('result.admin.broadsheet.class.arm.fetch'), this.filters)
                .then((res) => {
                    this.class_arms = res.data;
                })
                .catch((err) => {
                    // swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.getClassArmLoading = false;
                });
    },

    toggleSelectedSubject(){
        this.enable_checker = !this.enable_checker;
        // console.log("hee", this.enable_checker);
    },

    hosApprove(){
        this.$swal({
            icon: "warning",
            title: "School Head approval",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.hos_action_loading = true;
                this.render_key += 1;
                axios.post(this.$route('result.admin.broadsheet.hos.approve'),this.broadsheet_data.result_publish)
                .then(res => {
                    console.log(res);
                }).catch(err =>{
                    console.log(err);
                }) .finally(() => {
                    this.hos_action_loading = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    hosDisapprove(){
        this.$swal({
            icon: "warning",
            title: "School Head dissaproval",
            text: "Are you sure you want to withdraw this publication?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.hos_action_loading = true;
                this.render_key += 1;
                axios.post(this.$route('result.admin.broadsheet.hos.disapprove'),{id: this.broadsheet_data.result_publish.id})
                .then(res => {
                    // console.log(res);
                }).catch(err =>{
                    console.log(err);
                }) .finally(() => {
                    this.hos_action_loading = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    spaApprove(){
        this.$swal({
            icon: "warning",
            title: "SPA Approval",
            text: "Are you sure you want to approve this Broadsheet?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.spa_action_loading = true;
                this.render_key += 1;
                axios.post(this.$route('result.admin.broadsheet.spa.approve'),{data:[this.broadsheet_data, this.filters]})
                .then(res => {
                    // console.log(res);
                }).catch(err =>{
                    console.log(err);
                }) .finally(() => {
                    this.spa_action_loading = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    spaDisapproveEntire(){
        this.$swal({
            icon: "warning",
            title: "SPA disapproval",
            text: "Are you sure you want to disapprove the entire broadsheet?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.spa_action_loading = true;
                this.render_key += 1;
                axios.post(this.$route('result.admin.broadsheet.spa.disapprove_all'),this.broadsheet_data.result_publish)
                .then(res => {
                    // console.log(res);
                }).catch(err =>{
                    console.log(err);
                }) .finally(() => {
                    this.spa_action_loading = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },
    spaDisapproveSelective(){
        this.$swal({
            icon: "warning",
            title: "SPA dispproval",
            text: "Are you sure you want to disapprove selected subjects' scores?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.spa_action_loading = true;
                this.render_key += 1;
                let postData = {
                    result_publish: this.broadsheet_data.result_publish,
                    filters:this.filters.checkedSubjects,
                    groupFilter: this.filters.checkedGroupSubjects
                };
                axios.post(this.$route('result.admin.broadsheet.spa.disapprove_selected'),postData)
                .then(res => {
                    // console.log(res);
                }).catch(err =>{
                    console.log(err);
                }) .finally(() => {
                    this.spa_action_loading = false;
                    this.enable_checker = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    getBroadsheetData(){
        this.render_key += 1;
        this.loading = true;
        axios.post(this.$route('result.admin.broadsheet.fetch'),this.filters)
        .then(res => {
            this.broadsheet_data = res.data
            if(res.data.session_term.term.id == 3)
            {
                this.getNextClass(this.broadsheet_data)
            }
        }).catch(err =>{
            // console.log(err);
        }) .finally(() => {
            this.loading = false;
        })
    },

    calculateCummulative() {
      this.$swal({
            icon: "warning",
            title: "Calculate all term cummulative scores",
            text: "Are you sure you want perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
        }).then((result) => {
            if (result.value) {
                this.spa_action_loading = true;
                this.render_key += 1;
                axios.post(this.$route('result.admin.broadsheet.spa.calculate_cummulative'),{data:[this.broadsheet_data, this.filters]})
                .then(res => {
                }).catch(err =>{
                }) .finally(() => {
                    this.spa_action_loading = false;
                    this.getBroadsheetData();
                })
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    clearArmfilter(){
      this.filters.class_desc_id = '';
    },
    clearClassfilter(){
      this.filters.classId = '';
    },

    setSelectedRegDate(index, prev_comment, regid){
      this.selected_reg_data = {index, prev_comment, regid}
    },

    setSelectedBmiData(index, bmi_params, regid){
      this.selected_bmi_data = {index, bmi_params, regid}
    },

    showClassTeacherAdded(data) {
        this.broadsheet_data.registrations[data.index].class_teachers_comment = data.prev_comment
        this.render_key +=1;
    },

    showHosAdded(data) {
        this.broadsheet_data.registrations[data.index].hos_comment = data.prev_comment
        this.render_key +=1;
    },
    showBmiAdded(data) {
        this.broadsheet_data.registrations[data.index].bmi_params = data.bmi_params
        this.render_key +=1;
    },
    downloadBroadsheet() {
      this.loading = true;
      this.broadsheet_data.classId = this.filters.classId
      axios({
          url: this.$route('result.admin.broadsheet.download'),
          method: 'post',
          data: {reg: this.broadsheet_data, sessTerm: this.activeTerm},
          responseType: 'blob',
      }).then((response) => {
            var fileURL = window.URL.createObjectURL(new Blob([response.data]));
            var fileLink = document.createElement('a');

            fileLink.href = fileURL;
            fileLink.setAttribute('download', this.activeTerm.session.sesname + '_' + this.activeTerm.term.term_name + '_broadsheet.xlsx');
            document.body.appendChild(fileLink);

            fileLink.click();
      })
      .finally(() => this.loading = false);
    },
    //change promotion status
    changePromotionStatus(index, status){
      let reg = this.broadsheet_data.registrations[index];
    //   this.editListLoading = true;
        document.getElementById('spin'+index).style.display = 'block';
      document.getElementById('mark'+index).style.display = 'none';
      axios
          .post('/result/admin/broadsheet/promotion/edit', {reg, status})
          .then((res) => {
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.broadsheet_data.registrations[index].promotion_recommendation = res.data;
            this.promotionRefreshKey += 2
            this.promotionRefreshKey2 += 3
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            document.getElementById('mark'+index).style.display = 'block';
            document.getElementById('spin'+index).style.display = 'none';
          })
    },
    //get next class
    getNextClass(broadsheet_data){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/next-class', this.filters)
          .then((res) => {
            this.nextClass = res.data;
            this.broadsheet_data.registrations.map((data, i) => {
              this.selnextclass[i] = data.next_class_desc_id ? data.next_class_desc_id : this.nextClass[0].id
            })
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    getPromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/recommend', this.filters)
          .then((res) => {
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.getBroadsheetData();
            // this.programmes = res.data;
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
    //use promotion list
    usePromotionList(){
      this.loading = true;
      axios
          .post('/result/admin/broadsheet/promotion/use-recommendation', {'filter':this.filters, 'nextclass':this.selnextclass, 'reg': this.broadsheet_data.registrations })
          .then((res) => {
            toastr["success"](this.getMessage('SuccessMessage'), "Success");
            this.getBroadsheetData();
          })
          .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
            this.loading = false;
          })
    },
  },
  computed: {},
  mounted() {
    this.getSessionTerm();
    this.getSchoolProgrammes();
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style>
.table1 {
    float: left!important;
    height:200px;
    border-collapse: collapse;
  }
  #table-container {
    height: 800px;
    width: 200%;
    display: inline-block;
  }
  #big {
    display: inline-block;
    width:10000px;
  }
    .bmi .row {
        margin-right: 97px !important;
        margin-left: -1px !important;
    }
  td,tr,th{
      padding:0px;

  }
  .table{
      padding:0px;
      margin:0px;
  }

  .slant{
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    text-transform: uppercase;
  }

  .contain{
      width:100%;
      height:50px;
      margin:-5px;
  }

    .table-bordered {
        border: 1px solid #000000 !important;
    }
    .CustomOverflow{
        overflow-x: scroll;
    }
    .total td{
      background-color: #ffcb15 !important;
    }
    .total td:last-child {
      background-color: #0ca6e8 !important;
    }

    .headcol {
        position: absolute;
        width: 5em;
        left: 0;
        top: auto;
        border-top-width: 2px;
        margin-top: -1px;
    }
    .mySpin{
        display: none;
    }
    .subject-click:hover {
      color: #0068df !important;
      font-weight: 700 !important;
      font-size: 18px !important;
      text-decoration: underline;
    }
    .fixed-column {
      position: sticky;
      left: 0;
      z-index: 1;
      background-color: #ffffff;
    }
    .my-popover-class {
      background-color: #000000;
      color: #ffffff;
      border-radius: 10px !important;
      padding: 5px 2px !important;
    }
</style>
