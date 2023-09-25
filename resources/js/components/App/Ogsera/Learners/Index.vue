<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
                <li class="breadcrumb-item active" aria-current="page">learners</li>
            </ol>
        </nav>

        <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey" />
        </div>
        <div>
            <!-- <div class="col-12" v-if="subscriptionStatus && subscriptionStatus.status == 'active'">

            </div>
            <div class="col-8" v-else>
                <div class="alert alert-info" v-if="session_term">
                    You need an Active Subscription for <b>{{session_term}}</b>
                    <a target="tabs" href="/subscription" class="btn btn-success btn-sm ml-4">PAY NOW</a>
                </div>
            </div> -->
            <div class="col-8">
                <div class="alert alert-info">
                    <h4><b>Note:</b> This service is <b>FREE</b></h4>
                </div>
            </div>
        </div>
        <div class="main-card mb-4 mt-4 card" >
          <div class="card-header">
            <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>OGSERA Learners
            <div class="btn-actions-pane-right text-capitalize actions-icon-btn"
                v-if="userHasPermission('ogsera.admin.learnerid.generate')">
                <button class="btn btn-info btn-lg" @click="generateID">Generate Learners ID</button>
                <!-- <button :disabled="subscriptionStatus.status != 'active'" class="btn btn-info btn-lg" @click="generateID">Generate Learners ID</button> -->
            </div>
          </div>
          <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Search Filter</span>
                    </div>
                    <input type="text" @keyup.enter="searchData" v-model="search" class="form-control" placeholder="Name, email or Phone Number"/>
                    </div>
                </div>
            </div>
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="scroll-area-xlg">
                <table
                    class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                >
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="35%">Fullname</th>
                            <th width="15%">Email</th>
                            <th width="15%">Phone No.</th>
                            <th width="25%">Learner ID</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(student, index) in students" :key="student.id">
                            <td>{{index+1}}</td>
                            <td>
                            <div class="img float-left mr-3">
                                <a :href="student.image" target="_blank">
                                <img
                                    class="img-fluid rounded-circle"
                                    :src="student.image"
                                    alt="Student Image"
                                />
                                </a>
                            </div>
                            <div class="float-left">{{student.fullname}}</div>
                            </td>
                            <td>{{student.email == null ? '-' : student.email}}</td>
                            <td>{{student.phone == null ? '-' : student.phone}}</td>
                            <td>{{student.learner_id == null ? '-' : student.learner_id}}</td>
                        </tr>
                        <tr v-if="students==''" class="text-center">
                            <td colspan="5" class="container px-5 pt-3 pb-1">
                            <div class="alert alert-info">
                                <h5>No Student record uploaded yet</h5>
                            </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
          </div>
          <!-- <div class="text-right card-footer">
                <pagination :links="students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div> -->
        </div>
    </div>

  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";


library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    name: "OgseraLearners",
  props: {

  },
  components: {
    PageTitle,
    Pagination,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    stats: Statistics,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
        loading: false,
        heading: "OGSERA Learners",
        students: {},
        subheading: "View School learners and generate Learner ID",
        icon: "vsm-icon pe-7s-tools",
        search: "",
        stats: [
            { heading: "Total", user_type: "Students", value: 0 },
            { heading: "Total", user_type: "Generated LIN", value: 0 },
            // { heading: "Total", user_type: "", value: 0 },
        ],
        filter: {},
        componentKey: 0,
        currentPg: false,
        withLIN: 0,
        subscriptionStatus: {},
        session_term: ''
    }
  },

  methods: {
    checkSchoolSubscription() {
       this.loading = true;
        axios.get(this.$route('ogsera.registration.subscription'))
            .then((res) => {
                this.subscriptionStatus = res.data;
            })
            .catch((err) => {
            })
            .finally(() => {
              this.loading = false
            })
    },
    getAllStudents(filters = null, url = false) {
      this.loading = true;
      this.withLIN = 0;
      let uri = url ? url : this.$route("ogsera.learners.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.students = res.data;
          this.stats[0].value = this.students.length
          res.data.forEach((student) => {
            if(student.learner_id) {
                this.withLIN += 1
            }
            if (student.mname == null) {
              Object.assign(student, {
                fullname: student.lname + "  " + student.fname,
              });
            } else {
              Object.assign(student, {
                fullname:
                  student.lname + "  " + student.fname + "  " + student.mname,
              });
            }
          });
          this.stats[1].value = this.withLIN
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Student"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

    searchData() {
      this.filter.search = this.search;
      this.getAllStudents(this.filter);
    },

    generateID() {
        this.loading = true
        axios.get(this.$route('ogsera.learners.generate_id'))
            .then(() => {
                toastr.success('Learners ID generated successfully')
                this.getAllStudents(this.filter);
            })
            .finally(() => loading = false)
    },

    // method to get the next page of items
    getNextPage(k) {
      this.getAllStudents(this.filter, k);
      this.currentPg = k
    },
  },
  mounted : function(){
    this.getAllStudents();
    this.checkSchoolSubscription()
  },
  beforeCreate() {
    axios
      .get(this.$route("sessionterm.active"))
      .then((res) => {
        this.session_term = res.data.session + ' - ' + res.data.term;
      })
      .catch((err) => {
        // swal("Error", "Unable to fetch active session-term", "error");
      })
      .finally(() => {
        this.loading = false;
      });
  },
};
</script>
<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>
