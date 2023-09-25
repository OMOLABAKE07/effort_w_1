<template>
<div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-lighter icon-gradient bg-amy-crisp"></i>
                Available Chats
                <!-- {{$page.auth.user.id}} -->
              </div>
            </div>

          <div class="app-inner-layout chat-layout">

            <div class="app-inner-layout__wrapper">
                <div class="app-inner-layout__content card">
                    <chat-body :messages="messages" :agentRef="receiver_agent"
                    :agentName="agent_name" :clickstatus="clickStatus" :agentDetails="agent"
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
                                    <input placeholder="Search..." type="text" class="form-control" v-model="search"></div>
                            </li>
                            <li class="nav-item-header nav-item">Agents Online</li>
                        </ul>
                    </div>
                    <ul class="nav agent-list active">
                        <li class="nav-item"
                            @click="getMessages(agent)"
                            v-for="(agent) in filteredList" :key="agent.id"
                            :id = "agent.id"
                        >
                            <button :class="{active:agent.id === receiver_agent}" type="button" tabindex="0" class="dropdown-item">
                                <div class="widget-content p-0">
                                    <div class="widget-content-wrapper">
                                        <div class="widget-content-left mr-3">
                                            <div class="avatar-icon-wrapper">
                                                <div class="badge badge-bottom badge-success badge-dot badge-dot-lg"></div>
                                                <div class="avatar-icon"><img :src="agent.image" alt=""></div>
                                            </div>
                                        </div>
                                        <div class="widget-content-left">
                                            <div class="widget-heading">{{agent.name}}</div>
                                            <div class="widget-subheading">{{agent.email}}</div>
                                        </div>

                                        <span v-if="agent.unread" class="badge badge-pill badge-success widget-content-right"
                                            style="padding: 5px 5px !important; font-size:70% !important">
                                            {{agent.unread}}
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
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import chatbody from '@/components/Agent/Chat/chatbody.vue';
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

        // function to get agents
        this.getChatAgents();
    },
    computed: {
        // sort agents by ones with unread messages first
        sortedAgents() {
            return _.sortBy(this.agents, [(agent) => {
                // move any agent that is clicked on to the top
                if (agent == this.agent){
                    return Infinity;
                }
                return agent.unread;
            }]).reverse();
        },
         filteredList() {
      return this.sortedAgents.filter(agent => {
        return agent.name.toLowerCase().includes(this.search.toLowerCase())
      })
    }
    },
    layout: (h, page) => h(Main, [page]),

    data: function() {
        return {
            loading: false,
            icon: "vsm-icon pe-7s-share",
            filter: {},
            search: '',
            heading: 'Chats',
            subheading: 'This where to manage all Agent Chats',
            isMobileOpen: false,
            agents: Object,
            receiver_agent: null,
            agent_name:  null,
            clickStatus: false,
            messages: [],
            agent:null,
            chatBtn: false,
            showCheckBox: null,
            trashButton: null,
            cancelStatus: null,
            isChecked: null
        };
    },
    methods: {
        // function to get all agents except the loggedin agent to be listed on the page
        getChatAgents (filters = null, url = false) {
            this.loading = true;
            let uri = url ? url : this.$route("agent.chat_agents");
            axios
                .post(uri, { filters: filters })
                .then(res => {
                    this.agents = res.data;
                })
                .catch(err => {
                    swal("Error", this.getMessage('chatAgentFetchError'), "error");
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        // function to get all mesages
        getMessages(agent) {
            this.updateUnreadCount(agent, true);
            this.receiver_agent = agent.id; /* ## reference to each agent id to be used to style a selected agent list as active ##*/
            this.agent_name = agent.name; /* get agent name */
            this.clickStatus = true;
            this.messages=null;
            this.loading = true;
            this.agent=agent;
            this.showCheckBox=false;
            this.trashButton = true;
            this.cancelStatus = false,
            this.isChecked = false;
            axios
                .get("/agent/chat/get_messages?id=" + this.receiver_agent)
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
            if(this.agent && message.from == this.agent.id) {
                // if(this.$page.auth.user.id == message.to){
                this.messages.push(message);
                return;
            }

            this.updateUnreadCount(message.agent_from, false);

            if (this.$page.auth.user.id == message.to && message.from != this.agent.id ){
                toastr["success"]("You have a new message from " + message.agent_from.name, "Incoming Message");
            }
        },

        //function to update unread count
        updateUnreadCount(agent, reset){
            this.agents = this.agents.map((single) => {
                if (single.id != agent.id){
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
    .agent-list {
        height: 50%;
        overflow-y: auto;
        display: block;
    }
    .agent-list li {
        width: 100%;
    }
</style>
