<template>
  <div>
    <div class="row">
      <VueElementLoading :active="simpleLoading" spinner="line-scale" color="var(--primary)" />
      <div class="col-md-6 col-lg-3">
        <div class="card-shadow-danger mb-3 widget-chart widget-chart2 text-left card">
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-danger">
                    {{ used_days }}
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div class="progress-bar bg-danger" role="progressbar" :aria-valuenow="used_days" aria-valuemin="0"
                      aria-valuemax="total_days" :style="progressStyles"></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted opacity-6">
                  Days School Opened Out of {{ total_days }} days
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card-shadow-success mb-3 widget-chart widget-chart2 text-left card">
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-success">
                    {{ total_percent_days }}
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div class="progress-bar bg-success" role="progressbar" aria-valuenow="54" aria-valuemin="0"
                      aria-valuemax="100" :style="totalStyles"></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted opacity-6">
                  Total Percentage Punctuality Rate
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card-shadow-warning mb-3 widget-chart widget-chart2 text-left card">
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-warning">
                    {{ morning_percent_days }}
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div class="progress-bar bg-warning" role="progressbar" aria-valuenow="32" aria-valuemin="0"
                      aria-valuemax="100" :style="morningStyles"></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted opacity-6">
                  Percentage Punctuality Rate(Morning)
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="card-shadow-info mb-3 widget-chart widget-chart2 text-left card">
          <div class="widget-content p-0 w-100">
            <div class="widget-content-outer">
              <div class="widget-content-wrapper">
                <div class="widget-content-left pr-2 fsize-1">
                  <div class="widget-numbers mt-0 fsize-3 text-info">
                    {{ afternoon_percent_days }}
                  </div>
                </div>
                <div class="widget-content-right w-100">
                  <div class="progress-bar-xs progress">
                    <div class="progress-bar bg-info" role="progressbar" aria-valuenow="89" aria-valuemin="0"
                      aria-valuemax="100" :style="afternoonStyles"></div>
                  </div>
                </div>
              </div>
              <div class="widget-content-left fsize-1">
                <div class="text-muted opacity-6">
                  Percentage Punctuality Rate (Afternoon)
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="mb-3 card shadow-none">
      <div class="card-body">
        <div class="text-center">
          <b-form-group>
            <b-form-radio-group id="radio-group-1" v-model="selected" :options="options"
              name="radio-options"></b-form-radio-group>
          </b-form-group>
        </div>
        <div class="row mb-4">
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Select Class</span>
              </div>
              <select class="form-control custom-select" v-model="filter.classDescId" @change="getRecord()">
                <option value="">-- Select Class --</option>
                <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                  :value="class_desc.class_description_id">
                  {{ class_desc.className }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Week</span>
              </div>
              <select class="form-control custom-select" v-model="filter.weekId" @change="
                getDates();
              getRecord();
              ">
                <option value="">-- Select Week --</option>
                <option v-for="wk in weeks" :key="wk.wk_id" :value="wk.wk_id">
                  {{ wk.week_name }}
                </option>
              </select>
            </div>
          </div>
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Day</span>
              </div>
              <select class="form-control custom-select" v-model="filter.date">
                <option value="">-- Select Day --</option>
                <option v-for="dt in dates" :key="dt.key" :value="dt">
                  {{ dt }}
                </option>
              </select>
            </div>
          </div>
        </div>

        <div class="row">
          <center>
            <div class="alert alert-info" v-if="isFriday == true">
              <strong><span class="fa fa-info-circle"></span> Its the end of week
                today, kindly
                <inertia-link :href="$route('result.admin.mark_affective_and_psychomotor')" method="get"
                  class="text-info">CLICK HERE</inertia-link>
                to rate your pupils' affective and psychomotor domain for the
                week.</strong>
            </div>
          </center>
          <div class="col-md-9">
            <table class="table table-sm table-bordered table-striped table-hover table-responsive-sm"
              v-if="selected == 'morning' && record.length != 0">
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="25%">Fullname</th>
                  <!-- <th>Sex</th> -->
                  <th width="11%" class="text-center" v-if="filter.date == dates[0]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'morn', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'morn', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'morn', 'unmarked')"></i>
                    </div>Monday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Monday
                  </th>
                  <th th width=" 11%" class="text-center" v-if="filter.date == dates[1]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'morn', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'morn', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'morn', 'unmarked')"></i>
                    </div>Tuesday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Tuesday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[2]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'morn', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'morn', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'morn', 'unmarked')"></i>
                    </div>Wednesday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Wednesday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[3]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'morn', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'morn', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'morn', 'unmarked')"></i>
                    </div>Thursday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Thursday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[4]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'morn', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'morn', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'morn', 'unmarked')"></i>
                    </div>Friday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Friday
                  </th>
                  <th width="10%">Weekly Total</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(rec, index) in record" :key="rec.id">
                  <td>{{ index + 1 }}</td>
                  <td>
                    {{ rec[0] }}
                  </td>
                  <!-- <td>M</td> -->
                  <template v-for="(r, i) in rec[1]">
                    <td class="text-center" :key="r.id" v-if="!r.holiday_description">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        style="background: rgb(181, 253, 223) !important" v-if="r.date == filter.date">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                              JSON.parse(r.content).morning.reason == null
                              "></strong>
                            <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                              JSON.parse(r.content).morning.reason ==
                              'punctual'
                              "></strong>
                            <strong class="fa fa-check-circle text-info icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                              JSON.parse(r.content).morning.reason == 'late'
                              "></strong>
                            <strong class="fa fa-times-circle text-warning icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                              JSON.parse(r.content).morning.reason == 'sick'
                              "></strong>
                            <strong class="fa fa-times-circle text-focus icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                              JSON.parse(r.content).morning.reason ==
                              'holiday'
                              "></strong>
                            <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                              JSON.parse(r.content).morning.reason ==
                              'unpermitted'
                              "></strong>
                            <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                              JSON.parse(r.content).morning.reason == null
                              "></strong>
                            <strong class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).morning.is_present ==
                              null &&
                              JSON.parse(r.content).morning.reason == null
                              "></strong>
                          </span>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="
                              markAttendance(r.id, 'punctual', 1, 'morn')
                              ">
                              <i class="fa fa-check-circle text-success icon-t"></i>
                              <span> Present (Punctual)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, 'late', 1, 'morn')">
                              <i class="fa fa-check-circle text-info icon-t"></i>
                              <span> Present (Late)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, 'sick', 0, 'morn')">
                              <i class="fa fa-times-circle text-warning icon-t"></i>
                              <span> Absent (Sick)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="
                              markAttendance(r.id, 'holiday', 0, 'morn')
                              ">
                              <i class="fa fa-times-circle text-focus icon-t"></i>
                              <span> Absent (On Holiday)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="
                              markAttendance(r.id, 'unpermitted', 0, 'morn')
                              ">
                              <i class="fa fa-times-circle text-danger icon-t"></i>
                              <span> Absent (Without Permission)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, null, null, 'morn')">
                              <i class="fa fa-circle-o text-focus icon-t"></i>
                              <span>Unmark</span>
                            </button>
                          </div>
                        </b-dropdown>
                        <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                          JSON.parse(r.content).morning.reason == null &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                          JSON.parse(r.content).morning.reason ==
                          'punctual' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-check-circle text-info icon" v-if="JSON.parse(r.content).morning.is_present == 1 &&
                          JSON.parse(r.content).morning.reason == 'late' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-warning icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                          JSON.parse(r.content).morning.reason == 'sick' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-focus icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                          JSON.parse(r.content).morning.reason == 'holiday' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                          JSON.parse(r.content).morning.reason ==
                          'unpermitted' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).morning.is_present == 0 &&
                          JSON.parse(r.content).morning.reason == null &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).morning.is_present == null &&
                          JSON.parse(r.content).morning.reason == null &&
                          r.date != filter.date
                          "></strong>
                      </div>

                      <div v-else>
                        <!-- <span :id="'mark'+r.id" class="fa fa-spinner" style="display:none;"></span> -->
                        <strong :id="'check' + r.id" class="fa fa-times text-danger icon"
                          v-if="JSON.parse(r.content).morning.is_present == 0"></strong>
                        <strong :id="'check' + r.id" class="fa fa-check text-success icon"
                          v-if="JSON.parse(r.content).morning.is_present == 1"></strong>
                        <strong :id="'check' + r.id" class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).morning.is_present == null
                          "></strong>
                      </div>
                    </td>
                    <td v-else :key="r.id" class="bg-light text-center">
                      <strong>{{ r.holiday_description }}</strong>
                    </td>
                  </template>

                  <td class="text-center">{{ rec[1] | totalMorning }}</td>
                </tr>
              </tbody>
            </table>
            <table class="table table-sm table-bordered table-striped table-hover table-responsive-sm"
              v-if="selected == 'afternoon' && record.length != 0">
              <thead>
                <tr>
                  <th width="5%">#</th>
                  <th width="25%">Fullname</th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[0]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'aft', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'aft', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'aft', 'unmarked')"></i>
                    </div>Monday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Monday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[1]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'aft', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'aft', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'aft', 'unmarked')"></i>
                    </div>Tuesday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Tuesday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[2]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'aft', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'aft', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'aft', 'unmarked')"></i>
                    </div>Wednesday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Wednesday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[3]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'aft', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'aft', 'absent')"></i>
                      <i s class="fa fa-circle-o fa-2x font-weight-50 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'aft', 'unmarked')"></i>
                    </div>Thursday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Thursday
                  </th>
                  <th width="11%" class="text-center" v-if="filter.date == dates[4]">
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 1, 'aft', 'present')"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, 0, 'aft', 'absent')"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-50 text-dark" style="cursor:pointer"
                        @click="markAttendanceForAll(filter.classDescId, null, 'aft', 'unmarked')"></i>
                    </div>Friday
                  </th>
                  <th width="10%" class="text-center" v-else>
                    <div class="d-flex">
                      <i class="pe-7s-check pe-2x font-weight-bold text-success"></i>
                      <i class="pe-7s-close-circle pe-2x font-weight-bold text-danger"></i>
                      <i class="fa fa-circle-o fa-2x font-weight-100 text-dark"></i>
                    </div>Friday
                  </th>
                  <th width="10%">Weekly Total</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(rec, index) in record" :key="rec.id">
                  <td>{{ index + 1 }}</td>
                  <td>
                    {{ rec[0] }}
                  </td>
                  <!-- <td>M</td> -->

                  <template v-for="(r, i) in rec[1]">
                    <td class="text-center" :key="r.id" v-if="!r.holiday_description">
                      <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                        style="background: rgb(181, 253, 223) !important" v-if="r.date == filter.date">
                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                          <span slot="button-content">
                            <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              1 &&
                              JSON.parse(r.content).afternoon.reason == null
                              "></strong>
                            <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              1 &&
                              JSON.parse(r.content).afternoon.reason ==
                              'punctual'
                              "></strong>
                            <strong class="fa fa-check-circle text-info icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              1 &&
                              JSON.parse(r.content).afternoon.reason == 'late'
                              "></strong>
                            <strong class="fa fa-times-circle text-warning icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              0 &&
                              JSON.parse(r.content).afternoon.reason == 'sick'
                              "></strong>
                            <strong class="fa fa-times-circle text-focus icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              0 &&
                              JSON.parse(r.content).afternoon.reason ==
                              'holiday'
                              "></strong>
                            <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              0 &&
                              JSON.parse(r.content).afternoon.reason ==
                              'unpermitted'
                              "></strong>
                            <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              0 &&
                              JSON.parse(r.content).afternoon.reason == null
                              "></strong>
                            <strong class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                              null &&
                              JSON.parse(r.content).afternoon.reason == null
                              "></strong>
                          </span>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="
                              markAttendance(r.id, 'punctual', 1, 'aft')
                              ">
                              <i class="fa fa-check-circle text-success icon-t"></i>
                              <span> Present (Punctual)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, 'late', 1, 'aft')">
                              <i class="fa fa-check-circle text-info icon-t"></i>
                              <span> Present (Late)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, 'sick', 0, 'aft')">
                              <i class="fa fa-times-circle text-warning icon-t"></i>
                              <span> Absent (Sick)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, 'holiday', 0, 'aft')">
                              <i class="fa fa-times-circle text-focus icon-t"></i>
                              <span> Absent (On Holiday)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item" @click="
                              markAttendance(r.id, 'unpermitted', 0, 'aft')
                              ">
                              <i class="fa fa-times-circle text-danger icon-t"></i>
                              <span> Absent (Without Permission)</span>
                            </button>
                          </div>
                          <div>
                            <button type="button" tabindex="0" class="dropdown-item"
                              @click="markAttendance(r.id, null, null, 'aft')">
                              <i class="fa fa-circle-o text-focus icon-t"></i>
                              <span>Unmark</span>
                            </button>
                          </div>
                        </b-dropdown>
                        <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).afternoon.is_present == 1 &&
                          JSON.parse(r.content).afternoon.reason == null &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-check-circle text-success icon" v-if="JSON.parse(r.content).afternoon.is_present == 1 &&
                          JSON.parse(r.content).afternoon.reason ==
                          'punctual' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-check-circle text-info icon" v-if="JSON.parse(r.content).afternoon.is_present == 1 &&
                          JSON.parse(r.content).afternoon.reason == 'late' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-warning icon" v-if="JSON.parse(r.content).afternoon.is_present == 0 &&
                          JSON.parse(r.content).afternoon.reason == 'sick' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-focus icon" v-if="JSON.parse(r.content).afternoon.is_present == 0 &&
                          JSON.parse(r.content).afternoon.reason ==
                          'holiday' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).afternoon.is_present == 0 &&
                          JSON.parse(r.content).afternoon.reason ==
                          'unpermitted' &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-times-circle text-danger icon" v-if="JSON.parse(r.content).afternoon.is_present == 0 &&
                          JSON.parse(r.content).afternoon.reason == null &&
                          r.date != filter.date
                          "></strong>
                        <strong class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).afternoon.is_present ==
                          null &&
                          JSON.parse(r.content).afternoon.reason == null &&
                          r.date != filter.date
                          "></strong>
                      </div>

                      <div v-else>
                        <!-- <span :id="'mark'+r.id" class="fa fa-spinner" style="display:none;"></span> -->
                        <strong :id="'check' + r.id" class="fa fa-times text-danger icon"
                          v-if="JSON.parse(r.content).morning.is_present == 0"></strong>
                        <strong :id="'check' + r.id" class="fa fa-check text-success icon"
                          v-if="JSON.parse(r.content).morning.is_present == 1"></strong>
                        <strong :id="'check' + r.id" class="fa fa-circle-o text-focus icon" v-if="JSON.parse(r.content).morning.is_present == null
                          "></strong>
                      </div>
                    </td>
                    <td v-else :key="r.id" class="bg-light text-center">
                      <strong>{{ r.holiday_description }}</strong>
                    </td>
                  </template>

                  <td class="text-center">{{ rec[1] | totalAfternoon }}</td>
                </tr>
              </tbody>
            </table>
            <div class="text-center" v-if="record.length == 0">
              <div class="alert alert-warning">
                <h5>No record found</h5>
              </div>
            </div>
          </div>

          <div class="col-md-3">
            <h6>Marking Indicators</h6>
            <ul>
              <li>
                <span class="fa fa-check-circle text-success icon"></span>
                Present(Punctual)
              </li>
              <li>
                <span class="fa fa-check-circle text-info icon"></span> Present
                (Late)
              </li>
              <li>
                <span class="fa fa-times-circle text-warning icon"></span>
                Absent (Sick)
              </li>
              <li>
                <span class="fa fa-times-circle text-focus icon"></span> Absent
                (On Holiday)
              </li>
              <li>
                <span class="fa fa-times-circle text-danger icon"></span> Absent
                (Without Permission)
              </li>
              <li>
                <span class="fa fa-circle-o text-focus icon"></span> Yet to be
                marked
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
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
  props: {
    class_descriptions: {},
    weeks: {},
  },
  components: {
    Main,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    Pagination,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      i: 0,
      selected: "morning",
      options: [
        { text: "Morning", value: "morning" },
        { text: "Afternoon", value: "afternoon" },
      ],
      filter: {
        classDescId: "",
        weekId: "",
        date: "",
      },
      mark: "",
      dates: {},
      show: true,
      simpleLoading: false,
      form: new Form({
        id: "",
        status: "",
        reason: "",
        type: "",
        classDescId: "",
        weekId: "",
        date: "",
      }),
      record: {},
      records: {},
      total_days: "",
      used_days: Number,
      percent_days: "",
      morning_percent_days: "",
      afternoon_percent_days: "",
      total_percent_days: "",
      currentDate: "",
      isFriday: false,
    };
  },
  methods: {
    showAttendance(filters = null, url = false) {
      //   this.simpleLoading = true;
      let uri = url
        ? url
        : this.$route("app.attendance.take-attendance.get-students");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.record = Object.entries(res.data);
          this.records = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          //   this.simpleLoading = false;
        });
    },
    getRecord() {
      this.showAttendance(this.filter);
      this.getPunctualityRate(this.filter);
    },
    getDateRange(filters = null, url = false) {
      let uri = url ? url : this.$route("app.attendance.get-date-range");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.dates = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          //   this.simpleLoading = false;
        });
    },
    getDates() {
      this.getDateRange(this.filter);
    },
    // getNextPage(k) {
    //   this.showAttendance(this.filter,k);
    // },
    markAttendance(id, reason, status, type) {
      this.form.id = id;
      this.form.status = status;
      this.form.reason = reason;
      this.form.type = type;

      this.form
        .post("/attendance/mark_attendance")
        .then(({ data }) => {
          this.show = false;
          toastr["success"](this.getMessage("attendanceSuccess"), "Success");
          this.showAttendance();
        })
        .catch((err) => {
          toastr["success"](this.getMessage("attendanceFailed"), "Error");
        })
        .finally(() => { });
    },
    getPunctualityRate(filters = null, url = false) {
      this.simpleLoading = true;
      let uri = url ? url : this.$route("app.attendance.punctuality-rate");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.total_days = res.data.days;
          this.used_days = res.data.days_used;

          let percent = (this.used_days / Number(this.total_days)) * 100;
          this.percent_days = Math.floor(percent) + "%";

          this.morning_percent_days = res.data.morning;
          this.afternoon_percent_days = res.data.afternoon;
          this.total_percent_days = res.data.total_percent;

          this.simpleLoading = false;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.simpleLoading = false;
        });
    },
    checkFriday() {
      let today = new Date();
      if (today.getDay() == 5) {
        this.isFriday = true;
      }
    },

    markAttendanceForAll(classDescId, status, type, attVal) {
      // console.log(filters, 222);
      this.$swal({
        icon: "warning",
        title: "Mark attendance as " + attVal + " for all students",
        text: "Are you sure you want to Perform this operation ?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          this.attendanceloading = true

          this.form.status = status;
          this.form.type = type;
          this.form.classDescId = classDescId;
          this.form.weekId = this.filter.weekId;
          this.form.date = this.filter.date;

          this.form
            .post("/attendance/mark_attendance_for_class")

            .then((res) => {
              toastr.success('Operation Successful', "success");
              this.loading = false;
              eventBus.$emit("attendanceMarked");
            })
            .catch((err) => {
              this.attendanceloading = false
              // toastr.error('Operation Failed', "error");
            })
            .finally(() => {
              this.attendanceloading = false
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });

    },
  },
  filters: {
    totalMorning(value) {
      let tot = 0;
      value.forEach((e) => {
        tot = Number(tot + Number(JSON.parse(e.content).morning.is_present));
      });
      return tot;
    },
    totalAfternoon(value) {
      let tot = 0;
      value.forEach((e) => {
        tot = Number(tot + Number(JSON.parse(e.content).afternoon.is_present));
      });
      return tot;
    },
  },
  beforeCreate() {
    axios
      .get(this.$route("app.activeweek"))
      .then((res) => {
        this.filter.weekId = res.data.id;
        this.filter.date = new Date().toJSON().slice(0, 10).replace(/-/g, "-");
      })
      .catch((err) => {
        swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });

    axios
      .get(this.$route("app.attendance.take-attendance.get-classes"))
      .then((res) => {
        this.filter.classDescId = res.data[0].class_description_id;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active week", "error");
      })
      .finally(() => {
        // this.simpleLoading = false;
      });
  },
  created() {
    this.showAttendance(this.filter);
    eventBus.$on("attendanceMarked", () => {
      this.showAttendance(this.filter);
    });
    this.getPunctualityRate(this.filter);
    this.getDateRange(this.filter);
    this.checkFriday();
  },
  mounted() { },
  computed: {
    progressStyles() {
      return {
        width: this.percent_days,
      };
    },
    morningStyles() {
      return {
        width: this.morning_percent_days,
      };
    },
    afternoonStyles() {
      return {
        width: this.afternoon_percent_days,
      };
    },
    totalStyles() {
      return {
        width: this.total_percent_days,
      };
    },
  },
};
</script>

<style scoped>
li {
  list-style: none;
}

.icon {
  font-size: 18px;
}

.icon-t {
  font-size: 16px !important;
}

.reduce {
  padding: 3px !important;
  width: 50%;
}
</style>