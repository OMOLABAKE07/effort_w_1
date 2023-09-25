<template>
    <div>
        <div class="app-inner-layout__bottom-pane d-block text-center">
            <div class="mb-0 position-relative row form-group">
            
                <div class="col-8 col-sm-8" style="padding-right: 0;"  v-if="userHasPermission('forum.chat.text')">

                    <div v-if="reply == true" class="alert alert-info" role="alert">
                        <span v-html="this.currentMsg.message.text != '' ? this.currentMsg.message.text : this.currentMsg.message.media"></span>
                        <button type="button" class="close" @click="dontReply()">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>

                    <input @keyup.enter.prevent="sendMessageInput" placeholder="Type your message here..."
                        type="text" class="form-control-lg form-control" v-model="msg" style="
                        border-radius: 30px !important;
"                   >                  
                </div>
                <div class="col-4 col-sm-4 float-right">
                    <button class="btn btn-info b-circle" type="button"  v-if="userHasPermission('forum.chat.media')"  @click.prevent="$bvModal.show('file-upload')"><i class="fa fa-paperclip"></i></button>
                    <button class="btn btn-primary b-circle"  v-if="userHasPermission('forum.chat.text')" @click.prevent="sendMessageInput()">
                        <i class="fa fa-paper-plane"></i>
                    </button>
                </div>               
            </div>
        </div>

        <b-modal id="file-upload" hide-footer title="Attach File" v-if="userHasPermission('forum.chat.media')">
            <VueElementLoading :active="fileLoading" spinner="line-scale" color="var(--primary)" />
            <file-upload :formTitle="formTitle" @file-type="setFileType" :imgType="'video/*, image/*, audio/*'" v-on:fileInputData="getInputData($event)" />
            <p style="margin-top: 0 !important" class="text-small text-danger" v-if="(fileType != '') && (validateExt == false)">
                *Only Image, Picture, Video, Mp3 files are allowed 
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
import fileUpload from './fileUpload'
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
        },
        modelID:{
            type: Number
        },
        model:{
            type: String
        },
        currentMsg:{
            type: Object
        }
    },
    data: function() {
        return {
            reply: this.currentMsg.reply,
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

        dontReply(){
            this.currentMsg.reply = false
            this.reply = false
            this.$emit('dontReply')
        },

        // Method to send file attacment and save in the DB
        sendFile(){
            const data = new FormData;
            data.append('fileData', this.file);
            if (this.currentMsg.reply == true) {
                data.append("reply", this.currentMsg.message.text != '' ? '<i>' + this.currentMsg.message.text + '</i>' : this.currentMsg.message.media);     
            } 
            data.append('modelID', this.modelID);
            data.append('model', this.model);
            this.fileLoading = true;

            axios({
            method: 'post',
            url: this.$route("forum.chat.file"),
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
