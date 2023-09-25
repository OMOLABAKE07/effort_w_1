<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission.my_application')">My Applications</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Application Form</li>
      </ol>
    </nav>

    <div class="content">
      <div class="main-card mb-3 mt-3 card" style="margin-top:35px !important;">
            <VueElementLoading :active="AdmLoading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                  <center>
                    <img :src="batch_data.image" width="100px" alt />
                    <h1 style="text-transform:uppercase; font-weight:bold;">{{batch_data.sub_sch_name}}</h1>
                    <p><b>Address:</b> {{batch_data.sub_sch_address}}  <b>Phone:</b> {{batch_data.sub_sch_phone}}</p>
                    <h3>{{batch_data.sesname}} {{batch_data.prog_name}} Application Form</h3>
                  </center> <br>
                  <i style="font-size:16px;">Fields marked with <b class="text-danger">*</b> are required. Click on the <b class="text-primary">Save</b> button after filling the input fields in each section.</i> 
                  <h5 style="font-weight:bold;">Applicant's Basic Info.</h5>
                  <basic-info :batch = "batch_data"/>
                  <hr v-if="batch_data.require_payment == 'yes'">
                  <h5 style="font-weight:bold;" v-if="batch_data.require_payment == 'yes' && batch_data.pay_stage == '0'">Application Fee Payment</h5>
                  <application-fee :batch = "batch_data" v-if="batch_data.require_payment == 'yes' && batch_data.pay_stage == '0'"/>
                  <hr>
                  <h5 style="font-weight:bold;">Other Applicant's Details</h5>
                  <other-details :batch = "batch_data" />
                  <hr>
                  <submit-form  :batch = "batch_data"/>
            </div>
        </div> 
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import ApplicationForm from "@/components/App/Admission/Client/Application/application-form.vue";
import VerifyParent from "@/components/App/Admission/Client/Application/verify-parent.vue";
import BasicInfo from "@/components/App/Admission/Client/Application/basic-info.vue";
import MakePayment from "@/components/App/Admission/Client/Application/application-fee.vue";
import OtherDetails from "@/components/App/Admission/Client/Application/other-details.vue";
import AppList from "@/components/App/Admission/Client/Application/applicant-list.vue";
import SubmitForm from "@/components/App/Admission/Client/Parent/submit-appform.vue";

library.add(faTh);

export default {
  props: {
    my_modal: Object,
    batch_data: {},
    // applicants: {}
  },
  components: {
     Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
    "verify-parent": VerifyParent,
    "basic-info": BasicInfo,
    "application-fee":MakePayment,
    "other-details":OtherDetails,
    "applicant-list":AppList,
    "submit-form":SubmitForm
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "My Applications",
    // subheading: "Setup ",
    icon: "pe-7s-users icon-gradient bg-tempting-azure",
    tenant: {},
    AdmLoading: false,
  }},
  methods: {
    getTenant(){
      this.AdmLoading = true;
      axios
        .get(this.$route("app.tenant.details"))
        .then(res => {
              this.tenant = res.data;
        })
        .catch((err) => {
          
        })
        .finally(() => {
          this.AdmLoading = false;
        });
    },
  },
  created() {
    this.getTenant(); 
  },
  mounted: function () {

  },

}
</script>