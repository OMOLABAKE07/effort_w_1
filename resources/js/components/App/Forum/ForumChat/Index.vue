<template>
  <div>
      <div class="card" v-if="userHasPermission('forum.chat')">
          <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <div class="app-inner-layout__top-pane card-header">
                <div class="float-left">                                     
                    <h4 class="mb-0 text-nowrap text-capitalize">Class Interaction
                        <!-- <div class="opacity-7">Last Seen Online: <span class="opacity-8">10 minutes ago</span></div> -->
                    </h4>
                </div>
                <div class="float-right">
                </div>
            </div>
            <div class="chat-wrapper chat-wrapper2  card-body" v-chat-scroll style="height: 500px; overflow: scroll;">              
                <div class="chat-box-wrapper"></div>

                <div v-for="(message, index) in messages" :key="message.id">

                <!-- float meassages from logged in user to the right -->
                    <div class="float-right" style="clear:both !important" v-if="message.sender_id == $page.auth.user.id">
                        <div class="chat-box-wrapper chat-box-wrapper-right">                     
                            <div>
                                <small>
                                    <i>{{message.user.fname + ' ' + message.user.lname}}</i>
                                </small>
                                <div class="chat-box sent" v-html="message.media" v-if="message.media != ''"></div>
                                <div class="chat-box sent" v-if="message.text != ''">{{message.text}}</div>
                                <small class="alert alert-focus" style="width:80%; margin-left: 50px;" v-html="message.reply_to" v-if="message.reply_to != null"></small>
                                <small class="opacity-6">
                                    <font-awesome-icon icon="calendar-alt" />
                                    {{message.created_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}} 
                                    &nbsp;
                                    <i class="fa fa-caret-square-o-down" :id="'message-owner'+index" aria-hidden="true" style="cursor: pointer;"></i>
                                     <b-popover :target="'message-owner'+index" triggers="click">
                                         <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item"   
                                            @click="setCurrent(message);"                                      
                                        >
                                            <i class="pe-7s-back icon-gradient bg-focus mr-2"></i>
                                            Reply
                                        </button>
                                         <button
                                            type="button"
                                            tabindex="0"
                                            class="dropdown-item" 
                                            @click="deleteMessage(message.id);"                                                                                    
                                        >
                                            <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                            Delete
                                        </button>
                                    </b-popover>                               
                                </small>
                            </div>
                            <div>
                                <div class="avatar-icon-wrapper ml-1">
                                    <div class="badge badge-bottom btn-shine badge-success badge-dot badge-dot-lg"></div>
                                    <div class="avatar-icon avatar-icon-lg rounded"><img :src="message.user.image" alt=""></div>
                                </div>
                            </div>
                        </div>
                    </div>

                     <!-- float meassages to other users to the left -->
                    <div class="chat-box-wrapper" v-else>                        
                        <div>
                            <div class="avatar-icon-wrapper mr-1">
                                <div class="badge badge-bottom btn-shine badge-success badge-dot badge-dot-lg"></div>
                                <div class="avatar-icon avatar-icon-lg rounded"><img :src="message.user.image" alt=""></div>
                            </div>
                        </div>
                        <div>
                            <small>
                                <i>{{message.user.fname + ' ' + message.user.lname}}</i>
                            </small>
                            <div class="chat-box sent" v-html="message.media" v-if="message.media != ''"></div>
                            <div class="chat-box sent" v-if="message.text != ''">{{message.text}}</div>
                            <small class="alert alert-focus" style="width:80%; margin-right: 50px;" v-html="message.reply_to" v-if="message.reply_to != null"></small>
                            <small class="opacity-6">
                                <font-awesome-icon icon="calendar-alt" />
                                {{message.created_at | moment("dddd, MMMM Do YYYY, h:mm:ss a")}}
                                 &nbsp;
                                <i class="fa fa-caret-square-o-down" :id="'message-owner'+index" aria-hidden="true" style="cursor: pointer;"></i>
                                    <b-popover :target="'message-owner'+index" triggers="click">
                                        <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item" 
                                        @click="setCurrent(message);"                                          
                                    >
                                        <i class="pe-7s-back icon-gradient bg-focus mr-2"></i>
                                        Reply
                                    </button>                                  
                                </b-popover>                                
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <!--
                #       Hide the message input field until a user is clicked to be chatted with.
                ##      bind to a send-message event from the input field component to submit text from the input field into database
                ###     bind to a props to get the receiver Id
            -->
            <send-chat @dontReply="dontReplyFunc" @send-file="getSentMsg"  @send-message="sendMessage" :modelID="modelID" :model="model" :currentMsg="currentMsg" :key="reloadSc"></send-chat>
            </div>
        </div>
  </div>
</template>

<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import sendchat from "./sendChat"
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
    props:{
        modelID: Number,
        model: String,
    },
    data(){
        return {
            messages: [],
            agentDetails: {image: 'https://res.cloudinary.com/crownbirthltd/image/upload/v1597424758/psitywq3w0z4wzpojmp8.png'},
            showCheckBox: true,
            isTrashStatus: true,
            cancelStatus: true,
            Loading: false,
            currentMsg: {},
            reloadSc: Math.random(),
        }
    },
    methods: {
         // method to reveal or hide the agent list panel
        toggleLayoutClass(className) {
            const el = document.body;
                el.classList.add(className);
        },

        setCurrent(data){
            this.currentMsg = data
            this.currentMsg.reply = true
            this.reloadSc = Math.random()
        },

        deleteMessage(id){
            this.$swal({
            icon: "warning",
            title: "Delete Message",
            text: "Are you sure you want to perform this operation?",
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {
            if (result.value) {
              this.Loading = true;
              axios
                .post("/forum/delete/message", {id:id})
                .then((data) => {
                  toastr["success"](this.getMessage("SuccessMessage"), "Success");
                  this.getAllMessages();
                })
                .catch((error) => {
                  this.$swal("Error", this.getMessage("failedMessage"), "error");
                  this.Loading = false;
                });
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }
          });
        },

        getAllMessages(){
            this.Loading = true;
            axios
            .post(this.$route("get.all-forum-chat"), {modelID: this.modelID, model:this.model})
            .then(res => {            
                this.messages = res.data; 
                this.messages.forEach(e => {
                    e.message = JSON.parse(e.message)
                    e.text = e.message['text']
                    e.media = e.message['media']
                });             
            })
            .catch(err => {
                swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
                this.currentMsg = {}
            }); 
        },

        dontReplyFunc(){
            this.currentMsg.reply = false
        },

        // function to store messages into DB
        sendMessage(message){
            this.Loading = true;
            let data = new FormData();
            data.append("message", message.msg);
            if (this.currentMsg.reply == true) {
                data.append("reply", this.currentMsg.message.text != '' ? '<i>' + this.currentMsg.message.text + '</i>' : this.currentMsg.message.media);   
            }            
            data.append('modelID', this.modelID);
            data.append('model', this.model);

           axios.post(this.$route("forum.chat.message"), data)
                .then(response => {
                    // this.getAllMessages();
           }).catch(err => {
                swal("Error", err.response.data.message, "error");
            })
            .finally(er => {
                this.Loading = false;
            });
        },
        /*  
            method to push current file being sent into the messages array to be displayes on the sender's view. This..
            ...was emmitted from the sendchat component
        */
        getSentMsg(msg) {
            // this.messages.push(msg.message);
            this.getAllMessages();
        },
        // method to toggle the delete, cancel and checkbox display

        eventListener(response){
            console.log(response)
            // this.messages.push(response.message)
        },

    },
    mounted(){
        this.getAllMessages();
        this.currentMsg.reply = false

         /*
            ## laravel-echo method to listen to the message...
            ## ...broadcasted back from the server-side for messaging
        */
        Echo.channel('forum-chat')
            .listen('ForumChatEvent', (response) => { 
                console.log(response);               
                this.eventListener(response.message);
        });
    },
    created(){
        document.getElementsByTagName('body')[0].addEventListener('click', e => {
            this.$root.$emit('bv::hide::popover')
        });
    },
}

// Pusher.logToConsole = true;
</script>

<style scoped>

</style>