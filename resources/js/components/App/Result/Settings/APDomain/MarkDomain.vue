<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.attendance')">Result</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Affective & Psychomotor Domain</li>
      </ol>
    </nav>
   <div class="content">
    <div class="main-card mb-3 card shadow-none">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />

      <div class="card-header">
          <i class="header-icon lnr-checkmark-circle icon-gradient bg-plum-plate"></i>
           Rate Students Affective and Psychomotor Level
      </div>

      <div class="card-body">
         <div class="row mb-4 mt-3">
                <div class="col-12 mb-3">
                    <div class="alert alert-info">
                        You are expected to mark the result affectives and psychomotor domains <b>only once</b> for the current session term.
                        Any additional marking will override any previous update.
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.classDescId" @change="getRecord()">
                            <option value="">-- Select Class --</option>
                            <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id"
                                :value="class_desc.class_description_id">{{class_desc.className}}</option>
                        </select>
                    </div>
                </div>
                <!-- <div class="col-md-4 mb-3">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Week</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.weekId" @change="getRecord()">
                            <option value="">-- Select Week -- </option>
                            <option v-for="wk in weeks" :key="wk.wk_id" :value="wk.wk_id">
                                {{wk.week_name}}
                            </option>
                        </select>
                    </div>
                </div> -->
          </div>

          <div class="text-center">
                <b-form-group>
                    <b-form-radio-group
                        id="radio-group-1"
                        v-model="selected"
                        :options="options"
                        name="radio-options"
                    ></b-form-radio-group>
                </b-form-group>
          </div>

          <div class="row mt-3">
            <div class="col-md-12">
                <table class="table table-sm table-bordered table-striped table-hover table-responsive-sm" v-if = "selected == 'aff'">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="25%">Fullname</th>
                                    <th width="11%" v-for="af in affectives" :key="af.id">{{af.name}}</th>
                                    <th width="10%">Total</th>
                                </tr>
                            </thead>
                           <tbody>
                                <tr v-for ="(rec,index) in record" :key="rec.id">
                                    <td>{{index+1}}</td>
                                    <td>
                                       {{rec[0]}}
                                    </td>
                                    <td class="text-center" v-for="(value,key) in JSON.parse(rec[1][0].affective)" :key="key">
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"  right>
                                            <span slot="button-content">
                                              <span class="fa fa-circle-o text-focus icon-t" v-if="value == 0"></span>
                                              <span class="badge badge-danger mr-2" v-if="value == 1">{{value}}</span>
                                              <span class="badge badge-focus mr-2" v-if="value == 2">{{value}}</span>
                                              <span class="badge badge-warning mr-2" v-if="value == 3">{{value}}</span>
                                              <span class="badge badge-info mr-2" v-if="value == 4">{{value}}</span>
                                              <span class="badge badge-success mr-2" v-if="value == 5">{{value}}</span>
                                            </span>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,1,key,'aff')"
                                                >
                                                <span class="badge badge-danger mr-2">1</span> (Unsatisfactory)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,2,key,'aff')"
                                                >
                                                  <span class="badge badge-focus mr-2">2</span> (Below Average)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,3,key,'aff')"
                                                >
                                                <span class="badge badge-warning mr-2">3</span> (Average)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,4,key,'aff')"
                                                >
                                                <span class="badge badge-info mr-2">4</span> (Good)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,5,key,'aff')"
                                                >
                                                  <span class="badge badge-success mr-2">5</span> (Excellent)
                                                </button>
                                              </div>
                                          </b-dropdown>
                                        </div>
                                    </td>
                                    <td>{{JSON.parse(rec[1][0].affective) | weeklyTotal}}</td>
                                </tr>
                        </tbody>
                    </table>

                    <table class="table table-sm table-bordered table-striped table-hover table-responsive-sm" v-if = "selected == 'psy'">
                            <thead>
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="25%">Fullname</th>
                                    <th width="11%" v-for="p in psychomotors" :key="p.id">{{p.name}}</th>
                                    <th width="10%">Weekly Total</th>
                                </tr>
                            </thead>
                           <tbody>
                                <tr v-for ="(rec,index) in record" :key="rec.id">
                                    <td>{{index+1}}</td>
                                    <td>
                                       {{rec[0]}}
                                    </td>
                                    <td class="text-center" v-for="(value,key) in JSON.parse(rec[1][0].psychomotor)" :key="key">
                                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link"  right>
                                            <span slot="button-content">
                                              <span class="fa fa-circle-o text-focus icon-t" v-if="value == 0"></span>
                                              <span class="badge badge-danger mr-2" v-if="value == 1">{{value}}</span>
                                              <span class="badge badge-focus mr-2" v-if="value == 2">{{value}}</span>
                                              <span class="badge badge-warning mr-2" v-if="value == 3">{{value}}</span>
                                              <span class="badge badge-info mr-2" v-if="value == 4">{{value}}</span>
                                              <span class="badge badge-success mr-2" v-if="value == 5">{{value}}</span>
                                            </span>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,1,key,'psy')"
                                                >
                                                <span class="badge badge-danger mr-2">1</span> (Unsatisfactory)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,2,key,'psy')"
                                                >
                                                  <span class="badge badge-focus mr-2">2</span> (Below Average)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,3,key,'psy')"
                                                >
                                                <span class="badge badge-warning mr-2">3</span> (Average)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,4,key,'psy')"
                                                >
                                                <span class="badge badge-info mr-2">4</span> (Good)
                                                </button>
                                              </div>
                                              <div>
                                                <button
                                                  type="button"
                                                  tabindex="0"
                                                  class="dropdown-item"
                                                  @click="rateStudent(rec[1][0].id,5,key,'psy')"
                                                >
                                                  <span class="badge badge-success mr-2">5</span> (Excellent)
                                                </button>
                                              </div>
                                          </b-dropdown>
                                        </div>
                                    </td>
                                    <td>{{JSON.parse(rec[1][0].psychomotor) | weeklyTotal}}</td>
                                </tr>
                        </tbody>
                    </table>
            </div>
          </div>
      </div>

    </div>
    </div>
  </div>
</template>
<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VueElementLoading from "vue-element-loading";
import {ToggleButton} from 'vue-js-toggle-button';
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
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

  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    PageTitle,
    VueElementLoading,
    ToggleButton,
  },
   layout: (h, page) => h(Main, [page]),
  metaInfo() {
    return {
      title: "EDUTAMS - Mark Affective & Psychomotor",
    };
  },
  data() {
    return {
    class_descriptions:{},
    weeks:{},
    selected: 'aff',
     options: [
          { text: 'Affective', value: 'aff' },
          { text: 'Psychomotor', value: 'psy' },
        ],
      heading: "Affective & Psychomotor Domain",
      icon: "vsm-icon pe-7s-tools",
      loading:false,
      record:{},
      records:{},
      affectives:{},
      psychomotors:{},
      aff:[],
    filter: {
        classDescId: '',
        weekId: '',
      },
    form:new Form({
        id:'',
        status:'',
        type:'',
        val:''
      }),
    };
  },
  methods: {
      getClasses(){
        this.loading = true;
        axios
        .get("/attendance/attendance_get_classes")
        .then((res) => {
            this.class_descriptions = res.data;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
            });
            this.classId = this.class_descriptions[0].class_description_id;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
      },
      getWeek(){
        this.loading = true;
        axios
        .get("/weekterm")
        .then((res) => {
            this.weeks = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
      },
      getAffective(){
        this.loading = true;
        axios
        .get("/result/admin/get_affective")
        .then((res) => {
          this.affectives = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
      },
     getPsychomotor(){
        this.loading = true;
        axios
        .get("/result/admin/get_psychomotor")
        .then((res) => {
          this.psychomotors = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    showRating(filters = null, url = false){
      // this.loading = true;
      let uri = url ? url : this.$route("result.admin.get_affective_psychomotor_record");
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
          // this.loading = false;
        })
    },
    getRecord() {
        this.showRating(this.filter);
    },
  rateStudent(id,status,val,type) {
    this.form.id = id;
    this.form.status = status;
    this.form.val = val;
    this.form.type = type;

      this.form
        .post("/result/admin/rate_student")
        .then(({ data }) => {
         this.show = false;
          toastr["success"](
            "Student Rated Successfully",
            "Success"
          );
         this.showRating(this.filter);
        })
        .catch((err) => {

        toastr["success"](
           "Rating Failed",
            "Error"
          );
        })
        .finally(() => {

        });
   },
  },
  filters: {
   weeklyTotal(value){

      let tot = 0
      Object.entries(value).forEach(e => {
        tot = Number(tot + Number(e[1]))
      });
      return tot
    }
  },
 beforeCreate(){
      axios
        .get(this.$route('app.activeweek'))
        .then((res) => {
            this.filter.weekId = res.data.id;
        })
        .catch((err) => {
            swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });

      axios
        .get(this.$route('app.attendance.take-attendance.get-classes'))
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
    this.getWeek();
    this.getClasses();
    this.getAffective();
    this.getPsychomotor();
    this.showRating(this.filter);
  },
  mounted: function(){

  }
};
</script>
<style scoped>
.icon-t{
  font-size:16px !important;
  padding-right:5px;
}
</style>
