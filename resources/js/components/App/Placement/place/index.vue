<template>
  <div>
      <div class="card-body">
          <!-- <div class="text-right mb-1" v-if="requirePayment">
              <button  class="btn btn-lg btn-dark" type="button" @click="$bvModal.show('placemet-payment-requery')">Payment transaction</button>
              <button class="btn btn-lg btn-success" type="button" @click="$bvModal.show('placemet-payment');user_id=false">Make payment</button>
          </div>                 -->
        <div class="row mb-3">
        <!-- <div class="col-md-3">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Session</span>
            </div>
            <select @change="getPaginatedStudents(filters)" class="form-control custom-select" v-model="filters.ses_id">
                <option value="">-- Select -- </option>
                <option v-for="ses_term in session" :key="ses_term.id"
                    :value="ses_term.id">{{ses_term.sesname}}
                </option>
            </select>
            </div>
        </div> -->
        <!-- <div class="col-md-3 mb-2" >
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">School LGA</span>
                </div>
                <select
                class="form-control custom-select"
                v-model="filters.lga"
                @change="getPaginatedStudents(filters);"
                >
                <option value="">--Choose LGA--</option>
                <option v-for="lga in lgas" :value="lga.id" :key="lga.id">{{lga.lganame}}</option>
                </select>
            </div>
        </div> -->
        <!-- <div class="col-md-3 mb-2">
            <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">School category</span>
            </div>
            <select
                class="form-control custom-select"
                v-model="filters.school_category"
                @change="getPaginatedStudents(filters);"
            >
                <option value="">--Choose--</option>
                <option value="public">Public</option>
                <option value="private">Private</option>
            </select>
            </div>
        </div> -->
        <div class="col-md-3 mb-2 ">
            <!-- <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text">Search</span>
            </div>
            <input type="text" v-model="filters.search"  class="form-control">
            </div> -->
        </div>
        <!-- <div class="col-md-3 mb-2 ">
            <button @click="getPaginatedStudents(filters);" type="button" class="btn btn-success">Search</button>
        </div> -->



        </div>
        <div class="">
            <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
            />
        <div class="table-responsive-sm" v-if="all_students.data.length">
            <table class="table table-bordered table-sm table-striped table-hover">
            <thead>
                <tr>
                <th width="2%">#</th>
                <th width="38%">Student Information</th>
                <th width="28%">Placement Info</th>
                <th width="5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(stu, index) in all_students.data" :key="index">
                <td>{{ index + 1 }}</td>
                <td>
                    <div class="widget-content p-0">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                        <img
                            width="42"
                            height="50"
                            :src="stu.users.image"
                            alt=""
                            class="rounded"
                        />
                        </div>
                        <div class="widget-content-left">
                        <div class="widget-heading">
                            {{ stu.users.lname + " " + stu.users.fname + " " + stu.users.mname }}
                        </div>
                        <div class="widget-subheading">
                            {{ stu.users.sex }} {{ stu.users.dob }}
                        </div>
                        </div>
                        <div class="widget-content-right" v-if="stu.users.student.learner_id">
                        <div class="badge badge-danger">{{ stu.users.student.learner_id }}</div>
                        </div>
                    </div>
                    </div>
                    
                </td>
                
                <td>
                    
                    <div class="widget-content p-0" v-if="stu.users.student_placement !=null">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left mr-3">
                        <img
                            width="42"
                            height="50"
                            :src="stu.users.student_placement.secondary_school.school_logo"
                            alt=""
                            class="rounded"
                        />
                        </div>
                        <div class="widget-content-left">
                        <div class="widget-heading">{{ stu.users.student_placement.secondary_school.school_name }}</div>
                        <div class="widget-subheading">
                            {{ stu.users.student_placement.secondary_school.lga.lganame + " LGA" }}
                        </div>
                        <div class="widget-subheading">
                            {{ stu.users.student_placement.secondary_school.school_type.type }}
                        </div>
                        </div>
                        <div class="widget-content-right">
                        <div class="badge badge-danger">
                            {{stu.users.student_placement.secondary_school.school_code }}
                        </div>
                        </div>
                    </div>
                    </div>
                    <div class="alert alert-danger" v-else>
                    <p> Placement not set</p>
                    </div>
                </td>
                <td>
                    <div class="btn-actions-pane-right actions-icon-btn">
                    <b-dropdown
                        toggle-class="btn-icon btn-icon-only"
                        variant="link"
                        right
                    >
                        <span slot="button-content">
                        <font-awesome-icon icon="th" />
                        </span>
                       
                        <!-- <div v-if="requirePayment && stu.paymentStatus ==false ">
                            <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="
                                $bvModal.show('placemet-payment')
                                user_id=stu.users.user_id
                                "
                            >
                                <i class="dropdown-icon lnr-inbox"></i>
                                <span class="text-danger"><strong>Make payment</strong></span>
                            </button>
                        </div> -->
                         <!-- <div v-if="
                         requirePayment==false ||
                         requirePayment==true && stu.paymentStatus=='approved'
                        "> -->
                        <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="
                            $bvModal.show('set-placemet');
                            current=stu
                            "
                        >
                            <i class="dropdown-icon lnr-inbox"></i>
                            <span>Set student placement</span>
                        </button>
                        <!-- </div> -->
                    </b-dropdown>
                    </div>
                </td>
                </tr>
            </tbody>
            </table>
        </div>
        <div class="alert alert-info shadow-sm" v-else>
            <h4>No records found</h4>
        </div>
        </div>
    </div>
    <div class="card-footer">
        <pagination :links="all_students.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
    </div>
    <!-- Modals -->
    <b-modal size="xl" id="set-placemet" title="Placement" hide-footer>
        <Create :my_modal="$bvModal" @created="getPaginatedStudents(filters,currentLink)" :current="current" :lgas="lgas"  />
    </b-modal>

    <b-modal size="lg" id="placemet-payment" title="Placement payment" hide-footer>
        <placement-payment :user_id="user_id" :activeSession="sessionActive" :my_modal="$bvModal"  @created="getPaginatedStudents(filters,currentLink)" />
    </b-modal>
     <b-modal size="lg" id="placemet-payment-requery" title="Placement Requery" hide-footer>
        <placement-payment-requery  :activeSession="sessionActive" :my_modal="$bvModal"  @created="getPaginatedStudents(filters,currentLink)" />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from 'toastr';
import Pagination from "@/AppLayouts/Components/Pagination.vue";

import Create from './Partials/Create';
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
import PlacementPayment from './Partials/PlacementPayment.vue';
import PlacementPaymentRequery from './Partials/PlacementPaymentRequery.vue';

export default {
    props:['session', 'sessionActive', 'placement_admission_details'],
    components: {
        Pagination,
        'font-awesome-icon': FontAwesomeIcon,
        VueElementLoading,Create,
        PlacementPayment,PlacementPaymentRequery
    },
    data() {
        return {
        all_students: {data:[]},
        current: {},
        filters: {},
        lgas: {},
        analyticsLoading: false,
        loading: false,
        session_term:[],
        currentLink:'',
        lgas:[],
        currentLink:'',
        sessionActiveData:{},
        requirePayment:true,
        students:[],
        requery:false,
        user_id:false
        }
    },
    methods:{
        getPaginatedStudents(filters = null, url = false) {
            if(filters !=null && filters.search =="") delete filters.search
            this.loading = true
            let uri = url?  url : "/ogsera/placement/all-students"
            axios
            .post(uri, { filters: filters, placed: true })
            .then((res) => {
                this.loading = false
                this.all_students = res.data.data
                this.requery = res.data.requery
            })
            .catch((err) => {
                this.loading = false;
                if(500 || 400 ==err.response.status ) {
                    this.$swal("Error", "Network issue, please try again later", "error");

                    return
                }
                this.$swal("Error", "Something went wrong with the server", "error");

                
            })
            .finally(() => {
                this.loading = false
            })
        },
        // method to get the next page of items
        getNextPage(k) {
            this.currentLink =k;
            this.getPaginatedStudents(this.filters, k)

        },
       
        checkSchoolSubscription() {
            // this.loading = true;
            axios
            .get(this.$route("ogsera.registration.subscription"))
            .then((res) => {
                let sub = res.data;
                if (
                    sub.my_plans.plan_id == 22 ||
                    sub.my_plans.plan_id == 29 ||
                    sub.my_plans.plan_id == 30
                ) {
                    this.requirePayment=true;
                }
            })
            .catch((err) => {})
            .finally(() => {
                // this.loading = false;
            });
        },
    },
    mounted(){
        // this.checkSchoolSubscription()
        this.filters.ses_id = this.sessionActive.id
        this.getPaginatedStudents(this.filters)

    }
}
</script>

<style>

</style>