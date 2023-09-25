<template>
  <div class="main-card card">
    <VueElementLoading
      :active="admitLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
        <div class="card-body">
            <form @submit.prevent="changeAppFormStatus(user, 'admitted')">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session-Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="form.sessTermId" required>
                                <option value="">-- Select Term --</option>
                                <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
                                    {{ses_term.session.sesname + " - " + ses_term.term.term_name}}
                                </option>
                            </select>
                        </div>
                        <p style="color:red">{{validationError('sess_name')}}</p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Programme</span>
                            </div>
                            <select
                                class="custom-select form-control"
                                v-model="form.prog_id"
                                :class="{ 'is-invalid': form.errors.has('prog_id') }"
                                @change="getClassDesc()"
                                required
                            >
                                <option value="">-Choose-</option>
                                <option v-for="prog in programmes" :key="prog.id"
                                :value="prog.id"
                                >{{prog.prog_name}}</option>
                            </select>
                            <has-error :form="form" field="prog_id"></has-error>
                        </div>
                        <p style="color:red">{{validationError('sess_name')}}</p>
                    </div>
                    <div class="col-sm-12">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                                <span class="input-group-text" v-else>Available Classes</span>
                            </div>
                            <select @change="setClassId(form.classDescId)"
                                class="custom-select form-control"
                                v-model="form.classDescId"
                                :class="{ 'is-invalid': form.errors.has('class') }"
                                required
                            >
                                <option value="">-- Select Class --</option>
                                <option v-for="classname in class_descriptions" :key="classname.id" :value="classname.id">
                                    {{classname.className}}
                                </option>
                            </select>
                            <has-error :form="form" field="class"></has-error>
                        </div>
                    </div>
                </div>
                <div class="d-block text-right card-footer">
                    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                    <button type="submit" class="btn btn-primary btn-sm">Admit to class</button>
                </div>
            </form>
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
        my_modal: Object,
        sessions: {},
        user: Object
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading,
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Add Session/Term",
        };
    },
    data() {
        return {
            admitLoading: false,
            programmes:{},
            subschid: this.$cookies.get("current_sub_school"),
            getClassesLoading: false,
            form: new Form({
                prog_id: '',                        //  variable to hold the programme ID
                progName: '',                       //  variable to hold programme name
                classDescId: '',                    //  variable to hold class description ID
                classId: '',                         //  variable to hold class ID
                sessTermId: ''
            }),
            class_descriptions: {},
            className: '',
            sesTermAll: {}
        }
    },
    methods: {
        getAllProgrammes(){
            this.admitLoading = true;
            axios
                .post(this.$route("academics.subschool.programs", this.subschid))
                .then((res) => {
                    this.programmes = res.data;       
                })
                .catch((err) => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.admitLoading = false;
                });
        },
        getClassDesc(filters = null, url = false) {
            this.classDescId= '';
            if (this.prog_id !== ''){
                this.getClassesLoading = true;
                let uri = url ? url : this.$route("allocation.class_description", this.form.prog_id);
                axios
                    .post(uri, { filters: filters })
                    .then((res) => {
                        this.class_descriptions = res.data;
                        this.class_descriptions.forEach(class_description => {
                            Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
                        });
                    })
                    .catch((err) => {
                        swal("Error", this.getMessage("fetchError", ['Class Description']), "error");
                    })
                    .finally(() => {
                        this.getClassesLoading = false;
                    });
            }
        },

        //  function to set class ID
        setClassId(id){
            this.class_descriptions.forEach(cd => {
                if (id == ''){
                    this.form.classId = '';
                    this.className = '';
                }
               if(cd.id == id){
                   this.form.classId = cd.class_id;
                   this.className = cd.class_name + ' ' + cd.arm_name.toUpperCase();
               }
            });
        },

        //  function to change admission status to admitted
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
                this.admitLoading = true;
                axios
                    .post(this.$route('app.admission.process.manage_status'),
                        {
                            data: data,
                            status: status,
                            level: this.form.classId,
                            class: this.form.classDescId,
                            prog: this.form.prog_id,
                            classname: this.className,
                            sessTermId: this.form.sessTermId
                        }
                    )
                    .then((response) => {
                        toastr["success"](this.getMessage("SuccessMessage"), "Success");
                    })
                    .catch((error) => {
                        this.$swal("Error", error, "error");
                        this.errored = true;
                        this.admitLoading = false;
                    })
                    .finally(() => {
                        this.$inertia.visit("/admission/process_admission", { preserveScroll: true });
                        this.admitLoading = false;
                    });
                } else {
                    this.$swal("Cancelled", "Operation Canceled", "info");
                }
            });
        },

        getAllTerm() {
            this.admitLoading = true;
            axios
                .get("/sessionterm/subschool")
                .then((res) => {
                    this.sesTermAll = res.data.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.admitLoading = false;
                });
        },
        reloadData(){
            this.getAllProgrammes();
            this.getAllTerm();
        },
        closeMe() {
            this.my_modal.hide("show-admission-class");
        },
    },
    created: function () {
        this.reloadData();
    },
};
</script>
<style scoped>
</style>