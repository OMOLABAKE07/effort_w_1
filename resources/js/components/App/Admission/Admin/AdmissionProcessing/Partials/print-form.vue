<template>
  <div>
    <div class="content">
      <div class="main-card mb-3 mt-3 card" style="margin-top:35px !important;" ref="clickR">
        <VueElementLoading :active="appFormLoading" spinner="line-scale" color="var(--primary)"/>
    <div class="card-body" id="printSection">
        <PrintHeaderInfo/>
        <center>
            <h3>{{prospective.sesname}} {{prospective.prog_name}} Application Form</h3>
        </center> <br>
        <div class="row">
            <div class="col-sm-12">
                <div class="mb-3 card shadow-none">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        <b>BASIC INFORMATION</b>
                    </div>
                    <div class="card-body">
                      <table class="table table-sm table-hover table-bordered table-responsive-sm">
                        <tbody>
                            <tr>
                                <td rowspan="6" width="22%">
                                   <img :src="prospective.image" alt="Avatar 5" style="width:200px; height:200px; border: 4px solid #eee; border-radius: 15px;"/>
                                </td>
                                <td class="h6"><strong>Fullname :</strong> {{prospective.lname+' '+prospective.fname+' '+prospective.mname}}</td>
                                <td class="h6"><strong>Form Number :</strong> {{prospective.form_number}}</td>
                            </tr>
                            <tr>
                                <td class="h6"><strong>Gender :</strong> {{prospective.sex}}</td>
                                <td class="h6"><strong>Date of birth :</strong> {{prospective.dob}}</td>
                            </tr>
                            <tr>
                                <td class="h6"><strong>State of Origin :</strong> {{prospective.stname}}</td>
                                <td class="h6"><strong>Local Govt. Area :</strong> {{prospective.lganame}}</td>
                            </tr>
                            <tr>
                                <td class="h6"><strong>Religion :</strong> {{prospective.religion}}</td>
                                <td class="h6"><strong>Address :</strong> {{prospective.address}}</td>
                            </tr>
                        </tbody>
                      </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="mb-3 card shadow-none">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        <b>ENTRY INFORMATION</b>
                    </div>
                    <div class="card-body">
                       <table class="table table-sm table-hover table-bordered table-responsive-sm">
                            <tbody>
                                <tr>
                                    <td class="h6"><strong>Application Batch :</strong> {{prospective.sesname + ' - ' + prospective.prog_name + ' (' + prospective.batchname + ')'}}</td>
                                    <td class="h6"><strong>Study Mode :</strong> {{prospective.studymode_name}}</td>
                                    
                                </tr>
                                <tr>
                                    <td class="h6"><strong>Programme Applying For :</strong> {{prospective.prog_name}}</td>
                                    <td class="h6"><strong>Class Applying For :</strong> {{prospective.class_name}}</td>
                                </tr>
                            </tbody>
                      </table>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="mb-3 card shadow-none">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        <b>EDUCATION BACKGROUND</b>
                    </div>
                    <div class="card-body">
                       <table class="table table-sm table-hover table-bordered table-responsive-sm">
                            <tbody>
                                <tr>
                                    <td class="h6"><strong>Previous School Name :</strong> {{prospective.prev_school_name}}</td>
                                    <td class="h6"><strong>Previous School Address :</strong> {{prospective.prev_school_address}}</td>
                                </tr>
                            </tbody>
                      </table>
                    </div>
                </div>
                
            </div>
        </div>
        <div class="row" >
            <div class="col-sm-12">
                <div class="mb-3 card shadow-none">
                    <div class="card-header font-size-lg text-capitalize font-weight-normal">
                        <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
                        <b>PARENT/GUARDIAN INFORMATION</b>
                    </div>
                    <div class="card-body">
                     <table class="table table-sm table-hover table-bordered table-responsive-sm">
                            <tbody>
                                <tr>
                                    <td class="h6"><strong>Fullname :</strong> {{parent.lname + '  ' + parent.fname + '  ' + parent.mname}}</td>
                                    <td class="h6"><strong>Phone Number :</strong> {{parent.phone}}</td>
                                </tr>
                                <tr>
                                    <td class="h6"><strong>Email :</strong> {{parent.email}}</td>
                                    <td class="h6"><strong>Occupation :</strong> {{parent.occupation}}</td>
                                </tr>
                                <tr>
                                    <td colspan="4" class="h6"><strong>Address :</strong> {{parent.address}}</td>
                                </tr>
                            </tbody>
                      </table>
                    </div>
                </div>
                
            </div>
        </div>
         <button @click="printPage()" class="btn btn-lg btn-success px-lg-5 btn-shadow" v-if="printBtn == true"><span class="fa fa-print"></span> Print Application Form</button>
        </div>
      </div>
    </div>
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
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo';

library.add(faTh);

export default {
    props: {
        prospective: {},
        parent: {}
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        PrintHeaderInfo,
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
            printBtn:true
        }
    },

    methods: {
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
        printPage() {
          this.$htmlToPaper("printSection");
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
        reloadData(){
            this.getAllState();
            this.getClasses();
            this.getStudyMode();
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
    },
    
};
</script>
<style scoped>
</style>
