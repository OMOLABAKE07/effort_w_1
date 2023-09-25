<template>
<div>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon pe-7s-comment icon-gradient bg-amy-crisp"></i>
                Available Chats
                <!-- {{$page.auth.user.id}} -->
              </div>
            </div>

          <div class="app-inner-layout chat-layout">

            <div class="app-inner-layout__wrapper">
                <div class="app-inner-layout__content card">
                    <chat-body :messages="messages" :userRef="receiver_user"
                    :userName="user_name" :clickstatus="clickStatus" :userDetails="user"
                    :chatButton="chatBtn" :isTrash="showCheckBox" :isTrashStatus="trashButton"
                    :cancelstatus="cancelStatus" :ischecked="isChecked"></chat-body> <!-- #### component for chat body ######-->
                </div>
                <div class="app-inner-layout__sidebar card">
                    <div class="app-inner-layout__sidebar-header">
                        <ul class="nav flex-column">
                            <li class="pt-4 pl-3 pr-3 pb-3 nav-item">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <font-awesome-icon icon="search" />
                                        </div>
                                    </div>
                                    <input placeholder="Search..." @keyup.enter="searchUser" type="text" class="form-control" v-model="search"></div>
                            </li>
                            <li class="nav-item-header nav-item">Users Online</li>
                        </ul>
                    </div>
                    <ul class="nav user-list active">
                        <li class="nav-item"
                            @click="getMessages(user)"
                            v-for="(user) in filteredList" :key="user.id"
                            :id="user.id"
                        >
                            <button :class="{active:user.id == receiver_user}" type="button" tabindex="0" class="dropdown-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left mr-3">
                                            <div class="avatar-icon-wrapper">
                                                <div class="badge badge-bottom badge-success badge-dot badge-dot-lg"></div>
                                                <div class="avatar-icon"><img :src="user.image" alt=""></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left">
                                            <div class="widget-heading">{{user.fullname}}</div>
                                            <div v-if="(user.staff) || (user.student)"  class="widget-subheading">{{'('+ user.user_id + ')'}}</div>
                                            <div v-if="user.guardian" class="widget-subheading">{{'('+user.phone+')'}}</div>
                                        </div>

                                        <span v-if="user.unread" class="badge badge-pill badge-success widget-content-right"
                                            style="padding: 5px 5px !important; font-size:70% !important">
                                            {{user.unread}}
                                        </span>
                                    </div>
                                </div>
                            </button>
                        </li>
                    </ul>
                    <div class="app-inner-layout__sidebar-footer pb-3">
                        <ul class="nav flex-column">
                            <li class="nav-item-divider nav-item"></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        </div>
    </div>
    </div>
</div>



    <!-- End Manage module domain modal -->
  </div>
</template>


<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import chatbody from './chatbody.vue';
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
        PageTitle,
        "chat-body":chatbody,
        VuePerfectScrollbar,
        Pagination,
        Spinner,
        VueElementLoading,
        'font-awesome-icon': FontAwesomeIcon,

    },
    metaInfo() {
        return {
        title: "EDUTAMS - Chat management"
        };
    },
    mounted() {
        /*
            ## laravel-echo method to listen to the message...
            ## ...broadcasted back from the server-side for messaging
        */
        Echo.channel('chat')
            .listen('ChatEvent', (response) => {
                this.handleIncoming(response.message);
        });

        // function to get users
        this.getChatUsers();
    },
    computed: {
        // sort users by ones with unread messages first
        sortedUsers() {
            return _.sortBy(this.users, [(user) => {
                // move any user that is clicked on to the top
                if (user == this.user){
                    return Infinity;
                }
                return user.unread;
            }]).reverse();
        },
         filteredList() {
            return this.sortedUsers.filter(user => {
            return user.fullname.toLowerCase().includes(this.search.toLowerCase())
      })
    }
    },
    layout: (h, page) => h(Main, [page]),

    data: function() {
        return {
            loading: false,
            icon: "vsm-icon pe-7s-share",
            search: '',
            heading: 'Chats',
            subheading: 'This where to manage all Agent Chats',
            isMobileOpen: false,
            users: Object,
            receiver_user: null,
            user_name:  null,
            clickStatus: false,
            messages: [],
            user:null,
            chatBtn: false,
            showCheckBox: null,
            trashButton: false,
            cancelStatus: null,
            isChecked: null
        };
    },
    methods: {
        // function to get all users except the loggedin user to be listed on the page
        getChatUsers (filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("messaging.chats.users");
            axios
                .post(uri, { filters: filters })
                .then(res => {
                    this.users = res.data;
                    res.data.forEach(user => {
                    if(user.mname == null){
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname   });
                    }     else{
                        Object.assign(user, { fullname: user.lname + '  ' + user.fname + '  ' + user.mname   });
                    }           
            });
                })
                .catch(err => {
                    swal("Error", this.getMessage('chatAgentFetchError'), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        // function to get all mesages
        getMessages(user) {
            this.updateUnreadCount(user, true);
            this.receiver_user = user.id; /* ## reference to each user id to be used to style a selected user list as active ##*/
            this.user_name = user.fullname; /* get user name */
            this.clickStatus = true;
            this.messages=null;
            this.loading = true;
            this.user=user;
            this.showCheckBox=false;
            this.trashButton = true;
            this.cancelStatus = false,
            this.isChecked = false;
            axios
                .get("/messaging/chats/get_messages?id=" + this.receiver_user)
                .then(res => {
                    this.messages = res.data.message;
                    this.loading = false;
                })
                .catch(error => {
                    this.$swal("Error", error, "error");
                    this.errored = true;
                });
            this.chatBtn = false;
            document.body.classList.remove("open-mobile-menu");
        },

        // function to perform operations with the message broadcasted from the server
        handleIncoming(message){
            if(this.user && message.from == this.user.id) {
                // if(this.$page.auth.user.id == message.to){
                this.messages.push(message);
                return;
            }

            this.updateUnreadCount(message.user_from, false);

            if (this.$page.auth.user.id == message.to && message.from != this.user.id ){
                let fullname = '';
                if (message.user_from.mname == null){
                    fullname = message.user_from.lname + ' ' + message.user_from.fname  
                }else {
                    fullname = message.user_from.lname + ' ' + message.user_from.fname + ' ' + message.user_from.mname
                }

                toastr["success"]("You have a new message from " + fullname, "Incoming Message");
            }
        },

        //  function to search user 
        searchUser(){
            this.getChatUsers(this.search);
        },
        //function to update unread count
        updateUnreadCount(user, reset){
            this.users = this.users.map((single) => {
                if (single.id != user.id){
                    return single;
                }

                if (reset)
                    single.unread = 0;
                else
                    single.unread += 1;

                return single;
            });
        }
    }
}
//Pusher.logToConsole=true;
</script>

<style scoped>
    .user-list {
        max-height: 400px !important;
        overflow-y: auto;
        white-space: nowrap;
        display: block;
    }
    .user-list li {
        width: 100%;
    }
</style>
