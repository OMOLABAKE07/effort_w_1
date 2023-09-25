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
                        <span class="input-group-text">Programme</span>
                    </div>
                    <select class="form-control custom-select" v-model="prog_id"  @change="getClassDesc(); setProgName(prog_id)" required>
                        <option value="">--Select Programme--</option>
                        <option v-for="program in programmes" :key="program.id" :value="program.id">
                         {{program.prog_name}}
                        </option>
                    </select>
                </div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Classes</span>
                    </div>
                    <select class="form-control custom-select" v-model="classDescId" @change="setClassName(classDescId, class_descriptions)" required>
                        <option value="">--Select Class--</option>
                        <option v-for="classname in class_descriptions" :key="classname.id" :value="classname.id">
                            {{classname.className}}
                        </option>
                    </select>  
                </div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Study Mode</span>
                    </div>
                    <select class="form-control custom-select" v-model="st_mod" required>
                        <option value="">--Select Study Mode--</option>
                        <option v-for="st_mode in studyModes" :key="st_mode.id" :value="st_mode.id">{{st_mode.studymode_name}}</option>                  
                    </select>    
                </div>                         
            </div>
        </div><hr>
        <div class="row text-center mt-3 pt-2 pb-2">
            <div class="col-sm-6 pt-2" style="border-right:2px solid #7db117">
                <h4 class="mb-2">Step 2</h4>
                <button class="btn btn-success mt-2" :disabled="(prog_id=='') || (classDescId=='') || (st_mod=='')"  @click="downloadExcel">
                    <i class="fa fa-download mr-2"></i>Download Sample
                </button>
            </div>
            <div class="col-sm-6 pt-2 pb-2">
                <div class="custom-file" style="display:none !important">
                    <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" 
                        @change="onFileChange" :accept="fileType" ref="myFile"
                    >
                    <label class="custom-file-label" for="inputGroupFile01"></label>
                </div> 
                <h4 class="mb-2">Step 3</h4>
                <button class="btn btn-info mt-2" @click="selectFile"><i class="fa fa-upload mr-2"></i>Upload Document</button>
                <p style="margin-bottom: 2px !important">{{fileName}}</p>
                <p class="text-danger text-small" v-if="(fileName != '') && (fileExt !== 'vnd.openxmlformats-officedocument.spreadsheetml.sheet')">
                    *Only Excel (.Xslx) files are allowed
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
        my_modal: Object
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
        title: "EDUTAMS - Create Multiple Students"
        };
    },
    data() {
        return {
            loading: false,
            fileName: '',
            fileType:'',
            fileExt: '' ,
            programmes:{},                  //  variable to hold fetched programmes from DB
            studyModes:{},                  //  variable to hold study modes from DB 
            st_mod:'',                      //  variable to hold study mode Id
            classDescId:'',                  //  variable to hold class description Id
            prog_id:'',
            class_descriptions: '',
            getClassesLoading: false,
            classDescName: '',
            progName: '',
            subschid: this.$cookies.get("current_sub_school"),
            file:'' ,
            errors: {}
        }
    },
    methods: {
        downloadExcel(){
            axios({
                    url: this.$route('get_excel.students'),
                    method: 'post',
                    data: {
                        progId: this.prog_id,
                        classId: this.classDescId,
                        studyMode: this.st_mod,
                        classname: this.classDescName,
                        progName: this.progName
                    },
                    responseType: 'blob',
                }).then((response) => {
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', 'student_file.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                });
        },
        uploadExcel(){
            this.loading = true;
            axios({
                url: this.$route('upload_excel.students'),
                method: 'post',
                data: {
                    fileData: this.file
                }
                })
                .then((response) => {
                    this.loading = false;
                    if(response.status == 250){
                        this.errors = response.data;
                    }
                    else {
                        this.$emit('multiple-student-created', response);
                        toastr["success"](this.getMessage("createSuccess", ['Student']), "success"); 
                        this.closeMe();
                    }
                })
                .catch((err) => {
                    //handle error            
                    this.loading = false;
                    
                    if(err.response.data.message) {
                        swal("Error", err.response.data.message, "error");
                    }
                    else {
                       this.$swal("Error", err.response.data.error, "error");
                    }
                    
            });    
        },
        getStudyMode(){
            this.loading = true;
            axios
                .get(this.$route("registration.studymode.get"))
                .then((res) =>{
                    this.studyModes = res.data;
                })
                .catch((err) =>{
                    swal("Error", "unable to get study mode", "error");
                })
                .finally(() => {
                    this.loading = false;
                });
                
        },
        getAllProgrammes(){
        this.loading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;         
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.loading = false;
            });
        },
        getClassDesc(filters = null, url = false) {
            this.classDescId= '';
            if (this.prog_id !== ''){
                this.getClassesLoading = true;
                let uri = url ? url : this.$route("allocation.class_description", this.prog_id);
                axios
                    .post(uri, { filters: filters })
                    .then((res) => {
                    this.class_descriptions = res.data;
                    this.class_descriptions.forEach(class_description => {
                        Object.assign(class_description, {className: class_description.class_name + ' ' + class_description.arm_name.toUpperCase()})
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
        setProgName(id){
            this.programmes.forEach(prog => {
                if (id == ''){
                    this.progName = '';
                }
                if(prog.id == id){
                    this.progName = prog.prog_code;
                }
            });
        },
        setClassName(id, data){
            data.forEach(class_desc => {
                if (id == ''){
                    this.classDescName = '';
                }
                if(class_desc.id == id){
                    this.classDescName = class_desc.className;
                }
            });
        },
        reloadData(){
            this.getAllProgrammes();
            this.getStudyMode();
        },
        closeMe() {
            this.my_modal.hide("create-multiple-students");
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

            /////function to convert to base64
            let reader = new FileReader();
            reader.onloadend = (e)=>{
                let photo = e.target;
                this.imgValue = photo.result;
                ////////an event is created and you can listen to this event in any component to get base64 value
                //this.$emit('fileInputData', photo.result);
                this.file = photo.result;
            };
            reader.readAsDataURL(file);        
        }
    },
    mounted() {
        this.reloadData();
    }
}
</script>
<style scoped>

</style>