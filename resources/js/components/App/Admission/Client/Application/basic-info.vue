<template>
  <div class="main-card card shadow-none">
    <VueElementLoading
      :active="verifyLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
             <form @submit.prevent="createProspective">
                <div class="row">

                <div class="col-sm-8">
                  <div
                    id="preview"
                    style="display: flex; justify-content: center; align-items: center;"
                    class="col-md-12 mb-3"
                  >
                    <img v-if="prospective.image" :src="prospective.image" style="max-width: 100%; max-height: 200px;" />
                  </div>

                    <upload-passport 
                              :formTitle="formTitle"
                              :imgType="imgType"
                              v-on:imgData="getImgData($event)"   
                              v-if =  "$page.appform.stage1 == true"
                      />
                  </div>

                  <div class="col-sm-6">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Surname</span>
                          </div>
                          <input type="text" class="form-control" v-model = "prospective.lname" :disabled = "$page.appform.stage1 == false" required> <b class="text-danger">*</b>
                         
                      </div>
                  </div>

                  <div class="col-sm-6">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Firstname</span>
                          </div>
                          <input type="text" class="form-control" v-model = "prospective.fname" :disabled = "$page.appform.stage1 == false"  required> <b class="text-danger">*</b>
                      </div>
                  </div>

                  <div class="col-sm-6">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Middlename</span>
                          </div>
                          <input type="text" class="form-control" v-model = "prospective.mname" :disabled = "$page.appform.stage1 == false" required> <b class="text-danger">*</b>
                      </div>
                  </div>

                  <div class="col-sm-6">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Date of Birth</span>
                          </div>
                          <input type="date" class="form-control" v-model = "prospective.dob" :disabled = "$page.appform.stage1 == false" required> <b class="text-danger">*</b>
                        
                      </div>
                  </div>

                  <div class="col-sm-6">
                      <div class="input-group mb-3">
                          <div class="input-group-prepend">
                            <span class="input-group-text">Gender</span>
                          </div>
                          <select
                          class="form-control custom-select"
                          :disabled = "$page.appform.stage1 == false"
                          v-model = "prospective.sex"
                           required
                          >
                          <option value="male">Male</option>
                          <option value="female">Female</option>
                          </select> <b class="text-danger">*</b>
                         
                      </div>
                  </div>
                  </div>
                  <div class="text-right">
                      <button type="submit" class="btn-shadow btn-lg btn-primary" :disabled = "$page.appform.stage1 == false">Save & Continue</button>
                  </div>
               </form>
            </div>
        </div>
      </div>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import ImageUpload from "./upload-passport.vue";
//import ImageUpload from '@/components/App/Academic/Schools/ImageUpload';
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
    batch: {},
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "upload-passport":ImageUpload,
  },
  data () {
    return {
      verifyLoading: false,
      formTitle: "Upload Passport",
      imgType: "image/x-png,image/gif,image/jpeg",
      fileName: "Select image",
      filetype: "",
      prospective: {},
      form: {}
  }},
  methods: {
    getImgData(data) {
      this.prospective.image = data;
    },
    createProspective() {
      this.verifyLoading = true;
      this.form = new Form (this.prospective);
      this.form
        .post("/admission/application/create_prospective?id="+this.batch.session_id)
        .then(({ data }) => {
          this.verifyLoading = false;
          eventBus.$emit("createProspective");
          toastr["success"](
            this.getMessage("createSuccess" , ['Applicant Details']),
            "Success"
          );
        })
        .catch((err) => {
          this.verifyLoading = false;
          if(err.response.data.message) {
              swal("Error", err.response.data.message, "error");
          }
          else {
              this.$swal(
                "Error",
                this.getMessage("createFailed" ,['Applicant']),
                "error"
              );
          }

          // console.log(err)
        });
    },
    getProspective(){
      axios
        .get(this.$route("app.admission.application.prospective_details" , this.batch.batchid))
        .then(res => {
              this.prospective = res.data;
              eventBus.$emit('prospectiveIdSet', this.prospective.uuid);
              //localStorage.setItem('prospectiveId', this.prospective.uuid);
        })
        .catch((err) => {
          
        })
        .finally(() => {
          // this.AdmLoading = false;
        });
    },
  },
  created() {
    eventBus.$on('verifyParent', ()=>{
          this.getProspective();
    });
  },
  mounted: function () {
    this.getProspective()
    eventBus.$on('createProspective', ()=>{
          this.$page.appform.stage2 = true;
          this.getProspective();
    });
  },
};
</script>
<style scoped>
</style>