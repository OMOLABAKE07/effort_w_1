<template>
  <div class="main-card card shadow-none">
    <VueElementLoading
      :active="verifyLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Your Applications
        </div>
      </div>
      <div class="card-body">
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
            <thead>
                <tr>
                 <th>#</th>
                 <th>Name</th>
                 <th>Form Number</th>
                 <th>Application Form</th>
                 <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="(ap,index) in applicants" :key="ap.id">
                    <td>{{index+1}}</td>
                    <td>{{ap.lname}} {{ap.fname}} {{ap.mname}}</td>
                    <td>{{ap.form_number}}</td>
                    <td v-if="ap.form_submit == 'no'"><span class="badge badge-pill badge-warning">Not Completed</span></td>
                    <td v-if="ap.form_submit == 'yes'"><span class="badge badge-pill badge-success">Submitted</span></td>
                    <td>
                        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                             <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                    <span slot="button-content">
                                        <font-awesome-icon icon="th" />
                                    </span>
                                    <div v-if="ap.form_submit == 'no' && userHasPermission('app.admission.my_application.appform')">
                                      <inertia-link
                                       :href = "$route('app.admission.application.appform',{id: ap.admission_batch_id})"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="getApplicant(ap.pr_userid)"
                                      >
                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>Continue Application</span>
                                      </inertia-link>
                                  </div>
                                  <div v-if="ap.form_submit == 'yes' && ap.admission_status == 'pending' && ap.batch_status == 'open' && userHasPermission('app.admission.my_application.edit')">
                                      <inertia-link
                                        :href="$route('app.admission.process_application',{name:'edit-form',id:ap.pr_userid})"
                                        tabindex="0"
                                        class="dropdown-item"
                                      >
                                        <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>Edit Application Details</span>
                                      </inertia-link>
                                  </div>
                                  <div v-if="ap.form_submit == 'yes' && userHasPermission('app.admission.my_application.edit')">
                                      <inertia-link
                                          :href="'/admission/print_application/'+ ap.pr_userid"
                                          tabindex="0"
                                          class="dropdown-item"
                                      >
                                        <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>View Application Form</span>
                                      </inertia-link>
                                  </div>
                                  <div v-if="ap.form_submit == 'yes'  && userHasPermission('app.admission.my_application.edit')">
                                      <inertia-link
                                        :href="'/admission/application/view_status/' + ap.pr_userid"
                                        tabindex="0"
                                        class="dropdown-item"
                                      >
                                        <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>View Admission Status</span>
                                      </inertia-link>
                                  </div>
                                  <div v-if="ap.form_submit == 'yes' && ap.accept_admission_offer == 'yes' && userHasPermission('app.admission.my_application.edit')">
                                      <inertia-link
                                          :href="'/admission/application/print_letter/'+ ap.pr_userid"
                                          tabindex="0"
                                          class="dropdown-item"
                                      >
                                        <i class="pe-7s-look icon-gradient bg-happy-itmeo mr-2"></i>
                                        <span>Print Admission Letter</span>
                                      </inertia-link>
                                  </div>
                            </b-dropdown>
                       </div> 
                    </td>
                </tr>
            </tbody>
          </table>
          <div v-if="applicants.length == 0" class="text-center">
              <div class="alert alert-info">
                  <h5>You are yet to register any applicant.</h5>
              </div>
          </div>
      </div>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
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
    applicants: {},
    batch: {},
    subschid: '',
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
    };
  },
  data() {
    return {
      verifyLoading: false,
      showNew:false
    };
  },
  methods: {
  getApplicant(userid){
      axios
        .get(this.$route("app.admission.application.prospective" , userid))
        .then(res => {
              eventBus.$emit('editApplicant', res.data);
        })
        .catch((err) => {
          
        })
        .finally(() => {
          // this.AdmLoading = false;
        });
    },
  },
  mounted: function () {
    // console.log(this.applicants)
  },
};
</script>
<style scoped>
</style>