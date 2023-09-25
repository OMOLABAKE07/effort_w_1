<template>
    <div>
        <div class="app-inner-layout__bottom-pane d-block text-center">
            <div class="mb-0 position-relative row form-group">
            
                <div class="col-8 col-sm-10" style="padding-right: 0;">
                    <input @keyup.enter.prevent="sendMessageInput" placeholder="Type your message here..."
                        type="text" class="form-control-lg form-control" v-model="msg" style="
                        border-radius: 30px !important;
"                   >                  
                </div>
                <div class="col-2 col-sm-1" >
                    <button class="btn btn-info b-circle" type="button"  @click.prevent="selectFile; $bvModal.show('file-upload')"><i class="fa fa-paperclip"></i></button>
                </div>
                <div class="col-2 col-sm-1">
                    <button class="btn btn-primary b-circle" @click.prevent="sendMessageInput()">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>

        <b-modal id="file-upload" hide-footer title="Attach File">
            <VueElementLoading :active="fileLoading" spinner="line-scale" color="var(--primary)" />
            <file-upload :formTitle="formTitle" @file-type="setFileType" v-on:fileInputData="getInputData($event)" />
            <p style="margin-top: 0 !important" class="text-small text-danger" v-if="(fileType != '') && (validateExt == false)">
                *Only Image, Picture, Video, Pdf and Mp3 files are allowed 
            </p>
            <div class="d-block text-right card-footer">
                <button
                type="button"
                class="mr-2 btn btn-link btn-sm"
                @click="closeMe('file-upload')"
                >Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm" @click="sendFile()"
                    :disabled="(fileType == '') || (validateExt == false)">Attach
                </button>
            </div>
        </b-modal>
    </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import fileUpload from '@/components/Agent/Chat/fileUpload'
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
  faCog,
  faBusinessTime,
  faSearch,
  faStar,

} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
  faCog,
  faBusinessTime,
 faSearch,
 faStar

);

export default {
    components: {
        VuePerfectScrollbar,
        Pagination,
        Spinner,
        VueElementLoading,
        'font-awesome-icon': FontAwesomeIcon,
        "file-upload": fileUpload

    },
    mounted: function() {
    },
    layout: (h, page) => h(Main, [page]),
    props: {
        receiverId:{
            type: String
        }
    },
    data: function() {
        return {
            loading: false,
            fileLoading: false,
            icon: "vsm-icon pe-7s-share",
            filter: {},
            search:'',
            isMobileOpen: false,
            msg: null,                  // Variable to hold the sent message data
            file: '',                   // Variable to store the file data emitted from the fileUpload component
            formTitle: 'Attach File',   // Stores the title for the input label to be sent as props to the fileUpload component
            fileType: '',               // stores the file type (image, video etc.) emitted from the fileUpload component
            validateExt: false          // set to true or false if the file extension is part of the allowed extensions array 
        }
    },

    methods: {

        // function to send an event to the chatbody component to save messages in DB
        sendMessageInput() {
            if (this.msg !== null) {
                this.$emit('send-message', {'msg':this.msg});
                this.msg=null;
            }
        },

        // Method to send file attacment and save in the DB
        sendFile(){
            const data = new FormData;
            data.append('fileData', this.file);
            data.append('receiverId', this.receiverId);
            this.fileLoading = true;

            axios({
            method: 'post',
            url: this.$route("agent.chat.file"),
            data: data,
            })
            .then((response) => {

                //handle success
                this.fileLoading = false;
                this.closeMe('file-upload');
                this.$emit('send-file', response.data);  // emit the sent file to be listened to on the chatbody component
            })
            .catch((err) => {

                //handle error            
                this.fileLoading = false;
                this.$swal("Error", err.response.data.error, "error");
            });

        },

        // method to store the file data emitted by the fileUpload component into a variable
        getInputData(data){
            this.file = data;
        },

        /* 
           #   method to store the current file extension emitted from the fileUpload component and 
           ##  check if it is present in the allowed extensions array
        */

        setFileType(type){
            this.fileType = type;
            const typeExt = ['jpeg','gif','png','mp4','x-msvideo','avi','pdf','mpeg']; /* allowed extensions array */
            this.validateExt = typeExt.includes(this.fileType);
        },

        // Method to close modal
        closeMe(param) {
            this.$bvModal.hide(param);
            this.fileType='';
        }
    },

};
</script>

<style scoped>
    .b-circle{
        border-radius: 50% !important;
        padding: 10px 12px;
    }
    .b-circle .fa-paper-plane, .b-circle .fa-paperclip {
        font-size: 20px;
    }
</style>
