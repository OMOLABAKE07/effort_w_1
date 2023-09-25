<template>
  <div>
    <div v-if="name == 'edit-form'">
        <page-title v-if="prospective.mname == ''" 
            :heading="'Edit Application form for ' + prospective.lname + '  ' + prospective.fname" 
            :subheading="subheading" 
            :icon="icon">
        </page-title>
        <page-title v-else 
            :heading="'Edit Application form for ' + prospective.lname + '  ' + prospective.fname + '  ' + prospective.mname" 
            :subheading="subheading" 
            :icon="icon">
        </page-title>
    </div>
    <div v-else>
        <page-title v-if="prospective.mname == ''" 
            :heading="'Application Form Processing for ' + prospective.lname + '  ' + prospective.fname" 
            :subheading="subheading" 
            :icon="icon">
        </page-title>
        <page-title v-else 
            :heading="'Application Form Processing for ' + prospective.lname + '  ' + prospective.fname + '  ' + prospective.mname" 
            :subheading="subheading" 
            :icon="icon">
        </page-title>
    </div>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission.process_admission')">Application Processing</inertia-link></li>
          <li v-show="name=='process-form'" class="breadcrumb-item active" aria-current="page">Process Application Form</li>
          <li v-show="name=='edit-form'" class="breadcrumb-item active" aria-current="page">Edit Application Form</li>
      </ol>
    </nav>
    <!-- <div class="col-12 mb-3 float-right">
        <inertia-link class="btn btn-light btn-md px-5" :href="$route('app.admission.process_admission')"> 
            <i class="fa fa-arrow-left mr-3"></i>
            Go Back
        </inertia-link>
    </div> -->
    <div class="content">
        <VueElementLoading :active="appFormLoading" spinner="line-scale" color="var(--primary)"/>
        <div class="row">
            <div class="col-sm-4 pt-3">
                <center>
                  <img :src="prospective.image" alt="Avatar 5" style="width:300px; height:300px; border: 4px solid #eee; border-radius: 15px;"/>
              </center>
            </div>
            <div class="col-sm-8">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        Basic Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Surname</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.lname" 
                                    :disabled="name == 'process-form'" required> 
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Firstname</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.fname"
                                    :disabled="name == 'process-form'" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Middlename</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.mname"
                                    :disabled="name == 'process-form'" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Date of Birth</span>
                                    </div>
                                    <input type="date" class="form-control" v-model="prospective.dob"
                                    :disabled="name == 'process-form'" required> 
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select
                                    class="form-control custom-select"
                                    v-model="prospective.sex"
                                    :disabled="name == 'process-form'" required
                                    >
                                    <option value=" ">-- Select Sex --</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    </select> 
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Religion</span>
                                    </div>
                                    <select name="" id="" class="form-control custom-select" v-model="prospective.religion"
                                    :disabled="name == 'process-form'">
                                        <option value=" ">-- Select Religion --</option>
                                        <option value="Christianity">Christianity</option>
                                        <option value="Islam">Islam</option>
                                        <option value="Traditional">Traditional</option>
                                        <option value="others">Others</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">State of Origin</span>
                                    </div>
                                    <select v-if="prospective.state_id == null"
                                        class="form-control custom-select"
                                        v-model="prospective.state_id"
                                        @change="getLga(prospective.state_id)"
                                        :disabled="name == 'process-form'" 
                                    >
                                        <option value=" ">-- Select State --</option>
                                        <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                                    </select>
                                    <select v-if="prospective.state_id != null"
                                        class="form-control custom-select"
                                        v-model="prospective.state_id"
                                        @change="getLga(prospective.state_id)" 
                                        :disabled="name == 'process-form'"
                                    >
                                        <option value=" ">-- Select State --</option>
                                        <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text" v-if="getLgaLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                    <span class="input-group-text" v-else>LGA</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="prospective.lga_id" 
                                    :disabled="name == 'process-form'" name="lga_id">
                                    <option value=" ">-- Select L.G.A --</option>
                                    <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Study Mode</span>
                                    </div>
                                    <select name="" id="" class="form-control custom-select" v-model="prospective.study_mode_id"
                                    :disabled="name == 'process-form'">
                                        <option value=" ">--Select Study Mode--</option>
                                        <option v-for="stmode in studyModes" :key="stmode.id" :value="stmode.id">{{stmode.studymode_name}}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                    <span class="input-group-text">Intended Class</span>
                                    </div>
                                    <select name="" id="" class="form-control custom-select" v-model="prospective.intending_class_id"
                                    :disabled="name == 'process-form'">
                                        <option value="">--Select Class--</option>
                                        <option v-for="cl in classes" :key="cl.id" :value="cl.id">{{cl.class_name}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"></div>
                </div>
                
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        Application Details
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Form Number</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.form_number" 
                                    disabled required>
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Admission Batch</span>
                                    </div>
                                    <input type="text" class="form-control" disabled
                                        :value="prospective.sesname + ' - ' + prospective.prog_name + ' (' + prospective.batchname + ')'"
                                    >
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name!='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Admission Batch</span>
                                    </div>
                                    <select name="" id="" class="form-control custom-select" v-model="prospective.admission_batch_id"
                                    >
                                        <option value=" ">-- Select Admission Batch --</option>
                                        <option v-for="btch in allBatches" :key="btch.batch_id" :value="btch.batch_id">
                                            {{btch.sesname + ' - ' + btch.prog_name + ' (' + btch.batchname + ')'}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <!-- <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Entrance Exam Score</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.entrance_exam_score" 
                                    disabled required>
                                </div>
                            </div> -->
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Admission Status</span>
                                    </div>
                                    <select name="" id="" class="form-control custom-select" v-model="prospective.admission_status"
                                    :disabled="name == 'process-form'">
                                        <option value=" ">-- Select Status --</option>
                                        <option value="pending">Pending</option>
                                        <option value="admitted">Admitted</option>
                                        <option value="declined">Declined</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Form Submit</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.form_submit" 
                                    :disabled="name == 'process-form'" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Previous School Name</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="prospective.prev_school_name" 
                                    :disabled="name == 'process-form'" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Previous School Address</span>
                                    </div>
                                    <textarea name="" class="form-control" v-model="prospective.prev_school_address" 
                                        :disabled="name == 'process-form'"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"></div>
                </div>
                
            </div>
        </div>
        <div class="row" v-show="name=='process-form'">
            <div class="col-sm-12">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        Parent/Guardian Information
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Parent / Guardian Name</span>
                                    </div>
                                    <input type="text" class="form-control" :value="parent.lname + '  ' + parent.fname + '  ' + parent.mname"
                                    disabled required>
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Parent / Guardian Phone</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="parent.phone" disabled>
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Parent / Guardian Email</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="parent.email" 
                                    disabled required>
                                </div>
                            </div>
                            <div class="col-sm-6" v-show="name=='process-form'">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Parent / Guardian Occupation</span>
                                    </div>
                                    <input type="text" class="form-control" v-model="parent.occupation" 
                                    :disabled="name == 'process-form'" required>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="input-group mb-4">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Parent / Guardian Address</span>
                                    </div>
                                    <textarea name="" class="form-control" v-model="parent.address" 
                                        :disabled="name == 'process-form'"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"></div>
                </div>
                
            </div>
        </div>
        <div v-if="name == 'edit-form'" class="text-right mb-5">
            <button @click="updateApplication" class="btn btn-lg btn-alternate px-lg-5 btn-shadow">Update Application Details</button>
        </div>
        <div v-else class="row">
            <div class="col-sm-12">
                <div class="card-hover-shadow-2x mb-3 card">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        Treat Admission (Admission Officer)
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-sm-4">
                                <div class="row pt-2">
                                    <div class="col-12" v-if="prospective.use_assessment == 'yes'">
                                        <div class="input-group mb-4">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Entrance Exam Score</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="prospective.entrance_exam_score" disabled>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-lg btn-primary px-5" 
                                            @click="$bvModal.show('show-admission-class'); setProspective(prospective)">
                                            Admit
                                        </button>
                                    </div>
                                    <div class="col-6">
                                        <button class="btn btn-lg btn-danger float-right px-5" @click="changeAppFormStatus(prospective, 'declined')">Decline</button>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-1"></div>
                            <div class="col-sm-7">
                                <div class="row pt-2">
                                    <div class="col-sm-12" v-if="prospective.use_assessment == 'yes'">
                                        <div class="input-group mb-4">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Required Passmark</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="prospective.assessment_passmark" disabled>
                                        </div>
                                    </div>
                                    <div class="col-sm-5">
                                        <div class="input-group mb-4">
                                            <div class="input-group-prepend">
                                            <span class="input-group-text">Intended Class</span>
                                            </div>
                                            <select name="" id="" class="form-control" v-model="prospective.intending_class_id" disabled>
                                                <option value="">--Select Class--</option>
                                                <option v-for="cl in classes" :key="cl.id" :value="cl.id">{{cl.class_name}}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="input-group mb-4">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Programme</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="prospective.prog_name" disabled>
                                        </div>
                                    </div>
                                </div> 
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Admit Student modal  -->
    <b-modal size="md" id="show-admission-class" hide-footer>
        <template v-slot:modal-title>
            Admit {{prospDetails}}
            <b-badge href="#" variant="info" id="admitProspective" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
        </template>
        <b-popover
        :target="'admitProspective'"
        :placement="'right'"
        title="Admit Prospective Help"
        triggers="hover focus"
        :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
        ></b-popover>
        <admit-to-class
            :my_modal="this.$bvModal" :user="prospective"
        />
    </b-modal>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import showApplications from '@/components/App/Admission/Admin/AdmissionProcessing/show-applications';
import admitToClass from '@/components/App/Admission/Admin/AdmissionProcessing/Partials/admit-to-class';

library.add(faTh);

export default {
    props: {
        name: String,
        prospective: {},
        parent: {}
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        'admit-to-class': admitToClass,
        "font-awesome-icon": FontAwesomeIcon,
        "show-applications": showApplications
    },
    layout: (h, page) => h(Main, [page]),
    data(){
        return {
            subheading: "Process application form for set batches",
            icon: "pe-7s-user icon-gradient bg-tempting-azure",
            appFormLoading: false,
            my_modal: Object,
            prospDetails:'',
            states:{},
            getLgaLoading: false,
            lgas: {},
            classes: {},
            headerName: '',
            studyModes: {},
            allBatches: {}
        }
    },

    methods: {
        //  function to update application details from the server
        updateApplication(){
            this.appFormLoading = true;
            axios
                .post(this.$route('app.admission.edit_application_details'), this.prospective)
                .then((response) => {
                    toastr["success"](this.getMessage("SuccessMessage"), "Success");
                })
                .catch((error) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.$inertia.visit("/admission/process_admission", { preserveScroll: true });
                    this.appFormLoading = false;
                });
        },

        setProspective(details){
            this.prospDetails = this.prospective.lname + '  ' + this.prospective.fname + '  ' + this.prospective.mname;
        },

        //  function to get all states from the server
        getAllState() {
            axios
                .get(this.$route("app.states"))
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

        //  function to get all LGAs for a selected state
        getLga(data) {
            this.getLgaLoading = true;
            axios
                .get(this.$route("app.lgas", data))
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

        //  function to get study modes
        getStudyMode(){
            this.appFormLoading = true;
            axios
                .get(this.$route("registration.studymode.get"))
                .then((res) =>{
                    this.studyModes = res.data;
                    this.appFormLoading = false;
                })
                .catch((err) =>{
                    swal("Error", "unable to get study mode", "error");
                });
                
        },

        //  function to get classes
        getClasses() {
          axios
          .get(this.$route("academics.subschool.program.classes" , this.prospective.programme_id))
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
        changeAppFormStatus(data, status) {
            this.$swal({
                icon: "warning",
                title: "Change Applicant\'s Status",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                this.appFormLoading = true;
                axios
                    .post(this.$route('app.admission.process.manage_status'),
                        {
                            data: data,
                            status: status
                        }
                    )
                    .then((response) => {
                        toastr["success"](this.getMessage("SuccessMessage"), "Success");
                    })
                    .catch((error) => {
                        this.$swal("Error", error, "error");
                        this.errored = true;
                        this.appFormLoading = false;
                    })
                    .finally(() => {
                        this.$inertia.visit("/admission/process_admission", { preserveScroll: true });
                        this.appFormLoading = false;
                    });
                } else {
                    this.$swal("Cancelled", "Operation Canceled", "info");
                }
            });
        },

        //  method to get all Admission Batches
        getAllAdmBatches(){
            this.appStatusLoading = true;
            axios
                .post(this.$route("app.admission.setup.fetch_all_admission_batches"))
                .then((res) => {
                    this.allBatches = res.data;         
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.appStatusLoading = false;
                });
        },
        reloadData(){
            this.getAllState();
            this.getClasses();
            this.getStudyMode();
            this.getAllAdmBatches();
        },
        closeMe(param) {
        this.$bvModal.hide(param);
        },
    },
    created(){
        if(this.prospective.state_id != null){
            this.getLga(this.prospective.state_id)
        }
        this.reloadData();
    }
};
</script>
<style scoped>
</style>
