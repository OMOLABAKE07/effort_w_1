<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row mb-3">
            <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    <li v-for="err in errors" :key="err.error">{{err.error}}</li>
                </ul>
            </div>
            <div class="col-12 text-center">
                <h4>Step 1</h4>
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
                        <span class="input-group-text">Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="filter.type" @change="getEntities(filter.type)" required>
                        <option value="">--Select Type--</option>
                        <option v-for="(type, index) in caType" :key="type.display_name"
                            :value="index">
                            {{type.display_name}}
                        </option>
                    </select>
                </div>
            </div>
        </div><hr>
        <div class="row text-center mt-3 pt-2 pb-2">
            <div class="col-sm-12 pt-2">
                <div class="custom-file" style="display:none !important">
                    <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01"
                        @change="onFileChange" :accept="fileType" ref="myFile"
                    >
                    <label class="custom-file-label" for="inputGroupFile01"></label>
                </div>
                <h4 class="mb-2">Step 2</h4>
                <button class="btn btn-info mt-2" :disabled="filter.category == ''" @click="selectFile"><i class="fa fa-upload mr-2"></i>Select document to upload</button>
                <p style="margin-bottom: 2px !important">{{fileName}}</p>
                <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                    *Only Excel (.Xlsx) files are allowed
                </p>
            </div>
        </div>
    </div>
    <div class="d-block text-right card-footer">
    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
    <button type="submit" class="btn btn-primary btn-sm"
    :disabled="(fileName == '') || (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')" @click="uploadExcel">
        Upload
    </button>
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
        currentAllocation: {}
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
        title: "EDUTAMS - Upload Result"
        };
    },
    data() {
        return {
            loading: false,
            fileName: '',
            fileType:'',
            fileExt: '' ,
            file:'' ,
            errors: {},
            filter: {
                category: '',
                type: ''
            },
            settings: {},
            caType: {},
            caBreakDown: {},
            maxScore: '',
            displayName: '',
            newFile: ''
        }
    },
    methods: {
        uploadExcel(){
            this.loading = true;
            let form = new FormData();
            form.append('progId', this.currentAllocation.prog_id)
            form.append('classId', this.currentAllocation.class_description_id)
            form.append('classname', this.currentAllocation.className)
            form.append('progName', this.currentAllocation.prog_name)
            form.append('subjectId', this.currentAllocation.subject_id,)
            form.append('subjectName', this.currentAllocation.subject_name,)
            form.append('category', this.filter.category)
            form.append('type', this.filter.type)
            form.append('students', JSON.stringify(this.currentAllocation.students))
            form.append('caBreakDown', JSON.stringify(this.caBreakDown))
            form.append('displayName', this.displayName)
            form.append('sessTerm', this.currentAllocation.session_term_id)
            form.append('subject_teacher_id', this.currentAllocation.id)
            form.append('class_description_id', this.currentAllocation.class_description_id)
            form.append('caType', JSON.stringify(this.caType))
            form.append('fileData', this.file)
            form.append('file', this.newFile)
            const url = this.$route('result.admin.upload.upload_result')
            axios.post(url, form)
                .then((response) => {
                    this.loading = false;
                    if(response.status == 250){
                        this.errors = response.data;
                    }
                    else {
                        this.$emit('result-uploaded', response);
                        toastr["success"]("Result Upload Successful", "success");
                        this.closeMe();
                    }
                })
                .catch((err) => {
                    //handle error
                    this.loading = false;
                    this.$swal("Error", err.response.data.error, "error");
            });
        },
        getType(category){
            this.loading = true;
            this.errors = [];
            axios
                .post(this.$route('result.admin.upload.marks_configuration'), {
                    progId: this.currentAllocation.prog_id,
                    sessTerm: this.currentAllocation.session_term_id
                })
                .then((res) => {
                    this.settings = res.data;
                    if (category == 'exam'){
                        this.caBreakDown =
                            {"entity":{
                                display_name: "Exam",
                                max_score: this.settings[0].exam_max_score
                            }}
                        this.displayName = "Exam";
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
        getEntities(type){
            this.caBreakDown = this.caType[type].entities;
            this.displayName = this.caType[type].display_name;
        },
        closeMe() {
            this.my_modal.hide("upload-result");
        },
        selectFile(){
            const elem = this.$refs.myFile;
            elem.click();
        },
        ////////function to convert file to base64, show file name
        onFileChange(e) {
            const file = e.target.files[0];
            const splittedFileType = file.type.split('/')[0];
            const splittedFileExt = file.type.split('/')[1];
            this.fileType = splittedFileType;
            this.fileExt = splittedFileExt;
            //////variable to preview image (image local url)
            this.url = URL.createObjectURL(file);
            //////variable to show image name
            this.fileName = file.name;
            this.newFile = file;
        }
    },
    mounted() {
    }
}
</script>
<style scoped>

</style>
