<template>
    <div class="main-card card">
        <!--<div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
            <i class="pe-7s-info mr-2"/>This result edit will not take effect until approved by the school administrator
        </div> -->
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row mb-3">
            <div v-if="error" class="alert alert-danger col-12" role="alert">
                {{error}}
            </div>
            <div class="col-md-12 mt-2">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Subject</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.subjectID" required>
                        <option value="">--Select Subject--</option>
                        <option v-for="subj in subjects" :key="subj.id" 
                            :value="subj.subject_id">
                            {{subj.subject_name}}
                        </option>                
                    </select>    
                </div>                         
            </div>
            <div class="col-md-12 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Category</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.category" @change="getType(filter.category)" required>
                        <option value="">--Select category--</option>
                        <option value="ca">CA</option> 
                        <option value="exam">Exam</option>                 
                    </select>    
                </div>                         
            </div>
            <div class="col-md-12 mt-4" v-if="filter.category == 'ca'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">CA Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.type" @change="getEntities(filter.type)">
                        <option value="">--Select Type--</option>
                        <option v-for="(type, index) in caType" :key="type.display_name" 
                            :value="index">
                            {{type.display_name}}
                        </option>
                    </select>
                </div>
            </div>
            <div class="col-md-12 mt-4" v-if="filter.type != '' && filter.category == 'ca' ">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">CA Entity</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.entity" @change="calcScore(filter.entity)">
                        <option value="">--Select Entity--</option>
                        <option v-for="(brk, index) in caBreakDown" :key="index" 
                            :value="index">
                            {{brk.display_name}}
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </div>
    <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="button" class="mr-2 btn btn-primary btn-sm" @click="exportScore">Export</button>
    </div>
    <!-- </form> -->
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
  faQrcode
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
        currentexamined: {},
        quizTotalMark: Number,
        quizTitle: String,
        progId: Number,
        divId: Number
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Edit Result"
        };
    },
    data() {
        return {
            loading: false,
            filter: {
                category: '',
                type: '',
                entity: '',
                subjectID: '',
                score: null
            },
            settings: {},
            caType: {},
            caBreakDown: {},
            displayName: '',
            subjects: {},
            error: ''
        }
    },
    methods: {
        getType(category){
            this.loading = true;
            this.filter.score = null;
            this.error = '';
            axios
                .post(this.$route('result.admin.upload.marks_configuration'), 
                    {sessTerm:this.currentexamined.sess_term, progId: this.progId}
                )
                .then((res) => {
                    this.settings = res.data;
                    if (category == 'exam'){
                        let max_score = this.settings[0].exam_max_score;
                        this.filter.score = this.calculateFinalScore(max_score);
                    }
                    this.caType = JSON.parse(this.settings[0].ca_content);
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        getSubjects(){
            this.loading = true;
            axios
                .post(this.$route('quiz.admin.report.export_score.subjects'), {progId: this.progId})
                .then((res) => {
                    this.subjects = res.data;
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        getEntities(type){
            this.caBreakDown = this.caType[type].entities;
            this.displayName = this.caType[type].display_name;
        },
        calcScore(entity){
            let max_score = this.caBreakDown[entity].max_score;
            this.filter.score = this.calculateFinalScore(max_score);
        },
        calculateFinalScore(maximum_score){
            return (this.currentexamined.score / this.quizTotalMark) * maximum_score
        },
        exportScore()
        {
            this.loading = true;
            axios
                .post(this.$route('quiz.admin.report.export_score'), {
                    studentData: this.currentexamined,
                    quizData: this.filter,
                    caType: this.caType,
                    quizTitle: this.quizTitle
                })
                .then((res) => {
                    if(res.status == 280){
                        this.error = res.data.data;
                        return
                    } else {
                        toastr["success"](this.getMessage("SuccessMessage"),"Success");
                        this.closeMe();
                    }
                })
                .catch((err) => {
                    swal("Error", this.getMessage("failedMessage"), "error");
                })
                .finally(() => {
                    this.loading = false;
                })
        },
        closeMe() {
            this.my_modal.hide("export-modal");
        }
    },
    mounted() {
        this.getSubjects();
    }
}
</script>
<style scoped>

</style>