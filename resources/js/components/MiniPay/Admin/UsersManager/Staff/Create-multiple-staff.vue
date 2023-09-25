<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row pt-2 pb-2">
            <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    <li v-for="err in errors" :key="err.error">{{err.error}}</li>
                </ul>
            </div>
            <div class="col-sm-6 pt-2" style="border-right:2px solid #7db117">
                <h4 class="mb-2">Step 1</h4>
                <button class="btn btn-success mt-2" @click="downloadExcel"><i class="fa fa-download mr-2"></i>Download Sample</button> 
            </div>
            <div class="col-sm-6 pt-2 pb-2">
                <div class="custom-file" style="display:none !important">
                    <input type="file" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" 
                        @change="onFileChange" :accept="fileType" ref="myFile"
                    >
                    <label class="custom-file-label" for="inputGroupFile01"></label>
                </div>
                <h4 class="mb-2">Step 2</h4>
                <button class="btn btn-info mt-2" @click="selectFile"><i class="fa fa-upload mr-2"></i>Upload Document</button>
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
        title: "EDUTAMS - Create Multiple Staffs"
        };
    },
    data() {
        return {
          loading: false,
          fileName: '',
          fileType:'',
          fileExt: '',
          file:'',
          errors: {}  
        }
    },
    methods: {
        downloadExcel(){
            axios({
                    url: this.$route('get_excel.staff'),
                    method: 'post',
                    responseType: 'blob',
                }).then((response) => {
                     var fileURL = window.URL.createObjectURL(new Blob([response.data]));
                     var fileLink = document.createElement('a');

                     fileLink.href = fileURL;
                     fileLink.setAttribute('download', 'staff_file.xlsx');
                     document.body.appendChild(fileLink);

                     fileLink.click();
                });
        },
        uploadExcel(){
            this.loading = true;
            axios({
                url: this.$route('upload_excel.staff'),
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
                        this.$emit('multiple-staff-created', response);
                        toastr["success"](this.getMessage("createSuccess", ['Staff']), "success"); 
                        this.closeMe();
                    }
                })
                .catch((err) => {
                    //handle error            
                    this.loading = false;
                    this.$swal("Error", err.response.data.error, "error");
            });    
        },
        closeMe() {
            this.my_modal.hide("create-multiple-staffs");
        },
        selectFile(){
            const elem = this.$refs.myFile;
            elem.click();
        },
        ////////function to convert file to base64, show file name
        onFileChange(e) {
            const file = e.target.files[0];
            const splittedFileType = file.type.split('/')[0];
            this.fileType = splittedFileType;
            const splittedFileExt = file.type.split('/')[1];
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
                ////////this.$emit('fileInputData', photo.result);
                this.file = photo.result;
            };
            reader.readAsDataURL(file);       
        },
        download(usertype){
                this.loading = true;     
                let uri = this.$route("app.downloadSample");     
                axios
                .get(uri, {'user_type' : usertype})
                    .then(res => {
                        this.loading = false;
                        swal("Success", "succesfully downloaded sample", "success");
                    })
                    .catch(err => {
                    swal("Error", this.getMessage('failedMessage'), "error");
                    this.loading = false;
                    });  
        }
    }
}
</script>
<style scoped>

</style>