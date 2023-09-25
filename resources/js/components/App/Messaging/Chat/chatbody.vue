<template>
    <div>
        <div class="table-responsive">
            <div class="app-inner-layout__top-pane">
                <div class="pane-left">
                    <div class="mobile-app-menu-btn">
                        <button ref="myBtn" type="button" class="hamburger hamburger--elastic" v-bind:class="{ 'is-active' : chatButton }" @click="toggleLayoutClass('open-mobile-menu')">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                    <div class="avatar-icon-wrapper mr-2" v-if="clickstatus">
                        <div class="badge badge-bottom btn-shine badge-success badge-dot badge-dot-lg"></div>
                        <div class="avatar-icon avatar-icon-xl rounded"><img width="82" :src="userDetails.image" alt=""></div>
                    </div>
                    <h4 class="mb-0 text-nowrap text-capitalize" v-if="clickstatus">{{userName}}
                        <!-- <div class="opacity-7">Last Seen Online: <span class="opacity-8">10 minutes ago</span></div> -->
                    </h4>
                </div>
                <div class="pane-right">
                    <button title="Delete" type="button" @click="setTrashStatus" class="ml-2 btn btn-primary" v-if="showTrashButton">
                        <span class="opacity-7 mr-1">
                            <font-awesome-icon icon="trash-alt"/>
                        </span>
                    </button>
                    <button title="Cancel" type="button" @click="setCancelStatus" class="ml-2 btn btn-primary" v-if="cancelStatus" style="font-size: 16px;">
                        &times;
                    </button>
                    <button title="Delete" type="button" @click="deleteMessage" class="ml-2 btn btn-primary" v-if="isChecked">
                        <span class="opacity-7 mr-1">
                            <font-awesome-icon icon="trash-alt"/>
                        </span>
                    </button>
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                        <span slot="button-content">
                            <font-awesome-icon icon="cog" />
                        </span>
                    </b-dropdown>
                </div>
            </div>
            <div class="chat-wrapper chat-wrapper2" v-chat-scroll>
                <div v-if="!clickstatus" class="chat-bg text-center">
                    <img :src="'/images/chat-bg.png'" class="img-fluid">
                    <h3 class="text-success text-bold">Click on a User to start a chat!</h3>
                </div>
                <div class="chat-box-wrapper"></div>

                <div v-for="(message, index) in messages" :key="message.id">

                <!-- float meassages from logged in user to the right -->
                    <div class="float-right" style="clear:both !important" v-if="message.to == userRef">
                        <div class="chat-box-wrapper chat-box-wrapper-right">
                            <div class="custom-control custom-checkbox mb-3" v-if="showCheckBox == true">
                                <input type="checkbox" class="custom-control-input" @click="selectMessage(message.id, index, $event)" :id="message.id">
                                <label class="custom-control-label" :for="message.id"></label>
                            </div>
                            <div>
                                <div class="chat-box sent" v-html="message.message">{{message.message}}</div>
                                <small class="opacity-6">
                                    <font-awesome-icon icon="calendar-alt" />
                                    {{message.created_at}}
                                </small>
                            </div>
                            <div>
                                <div class="avatar-icon-wrapper ml-1">
                                    <div class="badge badge-bottom btn-shine badge-success badge-dot badge-dot-lg"></div>
                                    <div class="avatar-icon avatar-icon-lg rounded"><img :src="userDetails.image" alt=""></div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- float meassages to other users to the left -->
                    <div class="chat-box-wrapper" v-else>
                        <div>
                            <div class="avatar-icon-wrapper mr-1">
                                <div class="badge badge-bottom btn-shine badge-success badge-dot badge-dot-lg"></div>
                                <div class="avatar-icon avatar-icon-lg rounded"><img :src="userDetails.image" alt=""></div>
                            </div>
                        </div>
                        <div>
                            <div class="chat-box" v-html="message.message">{{message.message}}</div>
                            <small class="opacity-6">
                                <font-awesome-icon icon="calendar-alt" />
                                {{message.created_at}}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <!--
                #       Hide the message input field until a user is clicked to be chatted with.
                ##      bind to a send-message event from the input field component to submit text from the input field into database
                ###     bind to a props to get the receiver Id
            -->
            <send-chat v-if="clickstatus" :receiverId="userRef" @send-file="getSentMsg"  @send-message="sendMessage"></send-chat>
        </div>
    </div>
</template>


<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import sendchat from './sendchat.vue'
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
        faStar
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
        "send-chat": sendchat,
        'font-awesome-icon': FontAwesomeIcon,

    },
    metaInfo() {
        return {
        title: "EDUTAMS - Chat management"
        };
    },
    mounted: function() {
        this.showCheckBox = this.isTrash;
        this.cancelStatus = this.cancelstatus;
        this.isChecked = this.ischecked;
        
    },
    layout: (h, page) => h(Main, [page]),


    props: {
        messages: {
            type: Array         // Holds messages from the Index component
        },
        userRef: {
            type: String        // Holds the clicked (user to receive message) user's Id from the Index component
        },
        userName: {
            type:String         // Holds the clicked (user to receive message) user's Name from the Index component
        },
        clickstatus:{
            type:Boolean        // sets to true or false if an user is selected or not from the Index component
        },
        userDetails:{
            type:Object         // Holds the full details of the clicked user (user to receive message) from the Index component
        },
        chatButton: {           // sets to true or false if an user is selected or not from the Index component and determines if to...
            type: Boolean       // ...reveal or hide the users list block
        },
        isTrash: {
            type: Boolean       // sets to true or false if an user is selected or not from the Index component and determines...
        },                      // ...whether a checkbox should appear or hidden beside each messages. It is needed to delete messages
                             
        isTrashStatus: {        // sets to true or false if an user is selected or not from the Index component and determines...
            type: Boolean       // ...whether a delete button should appear or hidden beside each messages. It is needed to delete messages
        },
        cancelstatus: {         // sets to true or false if an user is selected or not from the Index component and determines...
            type: Boolean       // ...whether a cancel button should appear or hidden beside each messages. It is needed to delete messages
        },
        ischecked: {            // sets to true or false if an user is selected or not from the Index component and determines...
            type: Boolean       // ...whether the checkbox is checked. It is needed to delete messages
        }
    },
    data: function() {
        return {
            loading: false,
            icon: "vsm-icon pe-7s-share",
            filter: {},
            search:'',
            isMobileOpen: false,
            cancelStatus: false,                        // variable that sets to true or false if the cancel button is clicked or not
            showCheckBox: null,                          // variable to show checkbox depending if isTrash props is true or false
            showTrashButton: null,        // variable to show delete button if isTrashStatus props is true or false
            messageId: null,                            // variable to store selected message ID for deleting only that particular message
            messageIndex: null,                          // variable to store the array index of the current message to be deleted
            isChecked: null
        }
    },

    methods: {
        // method to reveal or hide the user list panel
        toggleLayoutClass(className) {
            const el = document.body;
                el.classList.add(className);
        },

        // function to store messages into DB
        sendMessage(message){
            let data = new FormData();
            data.append("message", message.msg);
            data.append("receiverId", this.userRef);

           axios.post(this.$route("messaging.chats.create"), data)
                .then(response => {
                    this.messages.push(response.data.message);
           });
        },
        /*  
            method to push current file being sent into the messages array to be displayes on the sender's view. This..
            ...was emmitted from the sendchat component
        */
        getSentMsg(msg) {
            this.messages.push(msg.message);
        },
        // method to toggle the delete, cancel and checkbox display
        setTrashStatus() {
            this.showCheckBox = true;
            this.showTrashButton=false;
            this.cancelStatus = true;
        },
        setCancelStatus() {
            this.showCheckBox = false;
            this.showTrashButton=true;
            this.cancelStatus = false;
        },
        selectMessage(value,index,event) {
            if (event.target.checked){
                this.isChecked = true;
                this.cancelStatus = false;
                this.messageId = value;
                this.messageIndex=index;
            } else {
                this.isChecked = false;
                this.cancelStatus = true;
                this.messageId = null;
                this.messageIndex=null;
            }
        },  // end of method too toggle display

        // method to delete message
        deleteMessage(){
            if(this.messageId !== null){
                let data = new FormData();
                data.append("id", this.messageId);

                this.$swal({
                    icon:'warning',
                    title: 'Delete Message ',
                    text: 'Are you sure you want to perform this operation?',
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes Continue!',
                    cancelButtonText: 'No, Exit!',
                    cancelButtonColor: '#d92550',
                    showCloseButton: true,
                    showLoaderOnConfirm: true
                    }).then((result) => {
                    if(result.value) {
                        axios({
                            method: 'post',
                            url: this.$route("messaging.chats.delete"),
                            data: data,
                            })
                            .then((response) => {
                                //handle success
                                this.loading = false;
                                this.$swal("Success", 'Message Successfully deleted!', "success");
                                this.messages.splice(this.index, 1);
                            })
                            .catch((response) => {
                                //handle error
                                this.loading = false;
                                this.$swal("Error", 'Unable to delete message', "error");
                        });
                    } else {
                            this.$swal('Cancelled', 'Operation Cancelled', 'info');
                            this.loading = false;
                    }
                });
            }
        }
    },

    watch: {
        isTrashStatus(){
            this.showTrashButton = this.isTrashStatus;
        }
    }
};
</script>

<style scoped>
    .chat-wrapper2 {
        height: 420px !important;
        overflow-y:auto;
    }
    .chat-box-wrapper{
        padding: 0.5rem 1.0rem !important;
    }
    .sent{
        background-color: #eeeeee !important;
    }
    .chat-bg{
        width: 500px;
        height: 300px;
        margin: 2px auto;  
    }
    @media only screen and (max-width: 767px) {
        .chat-bg{
            width:300px;
            height: 100px;
            margin-top: 100px;
        }
        .chat-bg h3{
            font-size: 16px !important;
        }
    }
</style>
