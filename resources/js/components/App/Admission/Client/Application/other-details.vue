<template>
  <div class="main-card card shadow-none">
    <VueElementLoading
      :active="detailsLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="card-body">
      <div class="row">
       <div class="col-sm-12">
          <form @submit.prevent="updateDetails">
           <div class="row">
             <div class="col-sm-6">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text">State of Origin</span>
                        </div>
                          <select v-if="prospective.state_id == null"
                            class="form-control custom-select"
                            v-model="prospective.state_id"
                            @change="getLga(prospective.state_id)" 
                            :disabled = "stage == false" required
                          >
                            <option value>-- Choose --</option>
                            <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                          </select> 
                          <select v-if="prospective.state_id != null"
                            class="form-control custom-select"
                            v-model="prospective.state_id"
                            @change="getLga(prospective.state_id)" 
                            :disabled = "stage == false" required
                          >
                            <option value>-- Choose --</option>
                            <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                          </select> <b class="text-danger">*</b>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text" v-if="getLgaLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                          <span class="input-group-text" v-else>LGA</span>
                        </div>
                        <select class="form-control custom-select" v-model="prospective.lga_id" name="lga_id" :disabled = "stage == false" required>
                          <option>-- Select L.G.A --</option>
                          <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                        </select> <b class="text-danger">*</b>
                    </div>
                </div>
                
                <div class="col-sm-6">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Religion</span>
                        </div>
                        <select name="" id="" class="form-control custom-select" :disabled = "stage == false" v-model="prospective.religion" required>
                            <option value="Christianity">Christianity</option>
                            <option value="Islam">Islam</option>
                            <option value="Traditional">Traditional</option>
                            <option value="others">Others</option>
                        </select> <b class="text-danger">*</b>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Intended Class</span>
                        </div>
                        <select name="" id="" class="form-control custom-select" :disabled = "stage == false" v-model="prospective.intending_class_id" required>
                            <option v-for= "cl in classes" :key="cl.id" :value="cl.id">{{cl.class_name}}</option>
                        </select> <b class="text-danger">*</b>
                    </div>
                </div>
  
                <div class="col-sm-6">
                    <div class="input-group mb-3">
                        <div class="input-group-prepend">
                          <span class="input-group-text">Study Mode</span>
                        </div>
                        <select class="form-control custom-select" :disabled = "stage == false" v-model="prospective.study_mode_id" required>
                            <option value="">-Select Study Mode-</option>
                            <option v-for="st_mode in studyModes" :key="st_mode.id" :value="st_mode.id">{{st_mode.studymode_name}}</option>
                        </select> <b class="text-danger">*</b>
                    </div>
                </div>

                </div>

                <hr>
              <h5 style="font-weight:bold;">Previous School Details <small class="text-info">(Optional)</small></h5>
              <!-- <i></i> -->
                <div class="row">
                    
                    <div class="col-sm-6">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <span class="input-group-text">School Name <small>(Presently Attending)</small></span>
                            </div>
                          <input type="text" class="form-control" :disabled = "stage == false" v-model="prospective.prev_school_name">
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="input-group mb-3">
                            <div class="input-group-prepend">
                            <span class="input-group-text">Address</span>
                            </div>
                          <textarea name="" class="form-control" :disabled = "stage == false" v-model="prospective.prev_school_address"></textarea>
                        </div>
                    </div>
                    
                </div>
                <div class="text-right">
                    <button type="submit" class="btn-shadow btn-lg btn-primary" :disabled = "stage == false">Save</button>
                </div>
            </form>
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
    batch:{},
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
      detailsLoading: false,
      getLgaLoading: false,
      lgas:{},
      states: {},
      classes:{},
      prospective:{},
      studyModes: {},
      form:{},
      stage: ''
    };
  },
  methods: {
     getLga(data) {
          this.getLgaLoading = true;
            axios
                .get(this.$route("app.fetch.lgas", data))
                .then((res) => {
                    this.lgas = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    this.getLgaLoading = false;
                });
        },
      getClasses() {
          axios
          .get(this.$route("academics.subschool.program.classes" , this.batch.programme_id))
          .then((res) => {
                    this.classes = res.data;
                })
                .catch((err) => {
                    // swal("Error", "Unable to fetch Local Govt Data ", "error");
                })
                .finally(() => {
                    // this.getLgaLoading = false;
                });
         },
      getAllState() {
      axios
        .get(this.$route("app.fetch.states"))
        .then((res) => {
          this.states = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch State Data ", "error");
        })
        .finally(() => {
          this.createStudentLoading = false;
        });
    },
     getProspective(){
      axios
        .get(this.$route("app.admission.application.prospective_details" , this.batch.batchid))
        .then(res => {
              this.prospective = res.data;
             
        })
        .catch((err) => {
          
        })
        .finally(() => {
         
        });
    },
    getStudyMode(){
            this.regLoading = true;
            axios
                .get(this.$route("registration.studymode.get"))
                .then((res) =>{
                    this.studyModes = res.data;
                    this.regLoading = false;
                })
                .catch((err) =>{
                    // swal("Error", "unable to get study mode", "error");
                });
                
    },
    getStage(){
       if(this.batch.require_payment == 'yes') {
          this.stage = this.$page.appform.stage3;
       } else {
         this.stage = this.$page.appform.stage2;
       }
    },
    updateDetails() {
    this.detailsLoading = true;
    this.form = new Form (this.prospective);
      this.form
        .post("/admission/application/update_prospective")
        .then(({ data }) => {
          this.detailsLoading  = false;
          this.$page.appform.stage4 = true;
          eventBus.$emit("updateDetails");
          toastr["success"](
            this.getMessage("createSuccess" , ['Applicant Details']),
            "Success"
          );
        })
        .catch((err) => {
          this.detailsLoading  = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed" ,['Applicant']),
            "error"
          );
          // console.log(err)
        });
    },
    
    reloadData() {
      this.getClasses();
      this.getProspective();
      this.getAllState();
      this.getStage();
      this.getStudyMode();
    }
  },
  created (){
    this.reloadData();
    
    eventBus.$on('createProspective', ()=>{
      this.$page.appform.stage2 = true;
      this.reloadData();
    });

    eventBus.$on('PaymentSuccess', ()=>{
        this.$page.appform.stage3 = true;
        this.reloadData();
    });
  },
  mounted: function () { 
      if(this.prospective.state_id != null){
            this.getLga(this.prospective.state_id)
        }
    eventBus.$on('updateDetails', ()=>{
      this.getProspective();
    });


  }
};
</script>
<style scoped>
</style>