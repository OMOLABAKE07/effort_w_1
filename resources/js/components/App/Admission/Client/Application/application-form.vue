<template>
 <div>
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
                  <hr>
                  <h5 style="font-weight:bold;">Parent/Guardian Details</h5>
                  <verify-parent :batchid="batch_data.batchid"/>
                  <hr v-if="applicants.length > 0">
                  <applicant-list :applicants = "applicants" :batch = "batch_data" v-if="applicants.length > 0 "/>
                  <hr v-if="applicants.length == 0 || showForm == true">
                  <h5 style="font-weight:bold;" v-if="applicants.length == 0 || showForm == true">Applicant's Basic Info.</h5>
                  <basic-info :batch = "batch_data" v-if="applicants.length == 0 || showForm == true"/>
                  <hr v-if="batch_data.require_payment == 'yes'">
                  <!--To do : Also check if the payment is before application -->
                  <h5 style="font-weight:bold;" v-if="batch_data.require_payment == 'yes' && batch_data.pay_stage == '0' && applicants.length == 0 || showForm == true">
                    <span>Application Fee Payment</span> 
                    <span class="float-right text-info" style="font-size: 13px !important; text-decoration: underline; cursor: pointer" @click="$bvModal.show('pay-cash');">
                      Having issues with online payment? Click Me
                    </span>
                  </h5>
                  <application-fee :batch= "batch_data" v-if="batch_data.require_payment == 'yes' && batch_data.pay_stage == '0' && applicants.length == 0 || showForm == true"/>
                  <hr v-if="applicants.length == 0 || showForm == true">
                  <h5 style="font-weight:bold;" v-if="applicants.length == 0 || showForm == true">Other Applicant's Details</h5>
                  <other-details :batch = "batch_data" v-if="applicants.length == 0  || showForm == true"/>
                  <hr v-if="applicants.length == 0 || showForm == true">
                  <submit-form v-if="applicants.length == 0 || showForm == true" :batch = "batch_data"/>
            </div>
        </div>

        

        <!-- Cash pay modal  -->
        <b-modal size="md" id="pay-cash" hide-footer :title="'Pay with Cash'">
          <div class="card">
            <div class="card-header">
              <h4>Contact</h4>
            </div>
            <div class="card-body test">
              <p style="font-size: 18px; text-decoration: uppercase: font-weight: 700">{{this.tenant.tenant.sch_name}}</p>
              <p>{{tenant.tenant.sch_address}}</p>
              <p>{{tenant.tenant.sch_phone}}</p>
            </div>
          </div>
        </b-modal>
 </div>
</template>
<script>
import Vue from "vue";
import VueElementLoading from "vue-element-loading";
import VerifyParent from "./verify-parent.vue";
import BasicInfo from "./basic-info.vue";
import MakePayment from "./application-fee.vue";
import OtherDetails from "./other-details.vue";
import AppList from "./applicant-list.vue";
import SubmitForm from "./submit-form.vue";
export default {
  props: {
    my_modal: Object,
    batch_data: {},
    applicants: {}
  },
  components: {
    VueElementLoading,
    "verify-parent": VerifyParent,
    "basic-info": BasicInfo,
    "application-fee":MakePayment,
    "other-details":OtherDetails,
    "applicant-list":AppList,
    "submit-form":SubmitForm
  },
  data () {
    return {
    tenant: {},
    AdmLoading: false,
    showForm:false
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
    localStorage.removeItem('prospectiveId');
    eventBus.$on('continueApplication', ()=>{
      this.showForm =  true;   
    });
    eventBus.$on('submitForm', ()=>{
      this.showForm =  false;   
    }) 
  },

}
</script>
<style scoped>
  .test p{
    margin-bottom: 5px !important;
  }
</style>