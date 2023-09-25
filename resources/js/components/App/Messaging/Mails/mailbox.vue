<template>
    <div>
        <div class="col-sm-12 mt-2">
            <stats :statistics="stats" :key="componentKey"/>
        </div>
        <div class="app-inner-layout">
            <div class="app-inner-layout__wrapper">
                <div class="app-inner-layout__content card">
                    <div>
                        <div class="app-inner-layout__top-pane">
                            <div class="pane-left">
                                <div class="mobile-app-menu-btn">
                                    <button type="button" class="hamburger hamburger--elastic" v-bind:class="{ 'is-active' : isMobileOpen }" @click="toggleLayoutClass('open-mobile-menu')">
                                        <span class="hamburger-box">
                                            <span class="hamburger-inner"></span>
                                        </span>
                                    </button>
                                </div>
                                <h4 v-if="clicked == 1" class="mb-0">Inbox</h4>
                                <h4 v-if="clicked == 2" class="mb-0">Sent Messages</h4>
                                <h4 v-if="clicked == 3" class="mb-0">Archived Messages</h4>
                            </div>
                            <div class="pane-right">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text">
                                            <font-awesome-icon icon="search" />
                                        </div>
                                    </div>
                                    <input placeholder="Search..." type="text" class="form-control"></div>
                            </div>
                        </div>
                        <div class="bg-white">
                            <inbox v-if="clicked == 1" :key="inboxKey"/>
                            <sent-mail v-if="clicked == 2" :key="sentKey"/>
                            <archive-mails v-if="clicked == 3" :key="allKey"/>
                            <view-inbox @inbox-back="clicked = 1" @inbox-deleted="clicked = 1" 
                                @inbox-archived="clicked = 1" 
                                :msgId="messageId" v-if="clicked == 4" :key="allKey"
                            />
                            <view-sent @sent-archived="clicked = 2" @sent-deleted="clicked = 2"
                                @back-to-sent="clicked = 2" :msgId="messageId" v-if="clicked == 5" :key="allKey"/>
                            <view-archive   
                                 @back-to-all="clicked = 3" @archive-deleted="clicked = 3"
                                 @archive-restored="clicked = 3" :msgId="messageId" v-if="clicked == 6" :key="allKey"/>
                        </div>
                    </div>
                </div>
                <div class="app-inner-layout__sidebar card">
                    <ul class="nav flex-column">
                        <li class="pt-4 pl-3 pr-3 pb-3 nav-item">
                            <button class="btn-pill btn-shadow btn btn-primary btn-block" @click="$bvModal.show('create-message')">Write New Email</button>
                        </li>
                        <li class="nav-item-header nav-item">My Account</li>
                        <li class="nav-item" @click="getInbox" :class="{'bg-light' : clicked == 1}">
                            <a href="javascript:void(0);" class="nav-link">
                                <i class="nav-link-icon pe-7s-chat"> </i><span>Inbox</span>
                                <div class="ml-auto badge badge-pill badge-info" v-if="unreadCount.count > 0">{{unreadCount.count}}</div>
                            </a>
                        </li>
                        <li class="nav-item" @click="getSent" :class="{'bg-light' : clicked == 2}">
                            <a href="javascript:void(0);" class="nav-link">
                                <i class="nav-link-icon pe-7s-wallet"> </i><span>Sent Items</span>
                            </a>
                        </li>
                        <li class="nav-item" @click="getArchive" :class="{'bg-light' : clicked == 3}">
                            <a href="javascript:void(0);" class="nav-link">
                                <i class="nav-link-icon pe-7s-config"> </i><span>Archived Messages</span>
                                <!-- <div class="ml-auto badge badge-success">New</div> -->
                            </a>
                        </li>
                        <!-- <li class="nav-item-divider nav-item"></li>
                        <li class="nav-item"><a href="javascript:void(0);" class="nav-link"><i class="nav-link-icon pe-7s-box2"> </i><span>Trash</span></a></li>
                        <li class="nav-item"><a href="javascript:void(0);" class="nav-link"><i class="nav-link-icon pe-7s-coffee"> </i><span>Others</span>
                            <div class="ml-auto badge badge-warning">512</div>
                        </a></li>
                        <li class="nav-item-divider nav-item"></li>
                        
                        <li class="nav-item-divider nav-item"></li>
                        <li class="nav-item-header nav-item">
                            Tags
                            <small class="ml-1">Important</small>
                        </li>
                        <li class="nav-item">
                            <button type="button" tabindex="0" class="center-elem dropdown-item">
                                <div class="badge ml-0 mr-3 badge-dot badge-dot-xl badge-success">Dark</div>
                                Important
                            </button>
                            <button type="button" tabindex="0" class="center-elem dropdown-item">
                                <div class="badge ml-0 mr-3 badge-dot badge-dot-xl badge-danger">Dark</div>
                                Favourites
                            </button>
                            <button type="button" tabindex="0" class="center-elem dropdown-item">
                                <div class="badge ml-0 mr-3 badge-dot badge-dot-xl badge-warning">Dark</div>
                                Actions
                            </button>
                            <div tabindex="-1" class="dropdown-divider"></div>
                            <button type="button" tabindex="0" class="center-elem dropdown-item">
                                <div class="badge ml-0 mr-3 badge-dot badge-dot-xl badge-primary">Dark</div>
                                Other Tags
                            </button>
                        </li> -->
                    </ul>
                </div>
            </div>
        </div>

        <!-- Create Single Entry Modal  -->
        <b-modal size="lg" id="create-message" hide-footer title="Compose e-mail">
            <create-message @message-added="showCreatedMail" :my_modal="this.$bvModal" />
        </b-modal>
    </div>
</template>
<script>
    import {library} from '@fortawesome/fontawesome-svg-core'
    import {
        faAngleDown,
        faTags,
        faStar,
        faSearch
    } from '@fortawesome/free-solid-svg-icons'
    import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'
    import createMessage from './create-message'
    import inbox from './inbox'
    import sentMail from './sent-mail'
    import archiveMessages from './archive-messages'
    import viewInbox from './view-inbox'
    import viewSent from './view-sent'
    import viewArchive from './view-archive'
    import toastr from "toastr"
    import Statistics from '@/components/App/UsersManager/Partials/Statistics';
    library.add(
        faAngleDown,
        faTags,
        faStar,
        faSearch
    );
    export default {
        components: {
            'font-awesome-icon': FontAwesomeIcon,
            "create-message": createMessage,
            inbox, 
            "sent-mail": sentMail,
            "archive-mails": archiveMessages,
            "view-inbox": viewInbox,
            "view-sent": viewSent,
            "view-archive": viewArchive,
            "stats": Statistics
        },
        data: () => ({
            isMobileOpen: false,
            clicked: 1,
            inboxKey: 0,
            sentKey: 0,
            allKey: 0,
            messageId: Number,
            stats: [
                {heading: 'Total', user_type: 'mail sent', value: 0},
                {heading: 'Total', user_type: 'mail sent in Active Term', value: 0},
                {heading: 'Total', user_type: 'mail Received', value: 0},
            ],
            componentKey: 0,
            unreadCount: {}
        }),

        methods: {
            getInbox(){
                this.clicked = 1;
                this.inboxKey += 1;
            },
            getSent(){
                this.clicked = 2;
                this.sentKey += 1;
            },
            getArchive(){
                this.clicked = 3;
                this.allKey += 1;
            },

            //  function to get mail statistics
            getMailStats(){
                axios
                    .get(this.$route("messaging.mail.statistics"))
                    .then((res) => {
                        this.stats[0].value = res.data.data.all;
                        this.stats[1].value = res.data.data.term_message;
                        this.stats[2].value = res.data.data.received;
                    })
                    .catch((err) => {
                        swal("Error", "Unable to fetch Mail Statistics ", "error");
                    })
                    .finally(() => {
                    
                    });
            },

            //  function to reload the view when new mail is sent
            showCreatedMail(data){
                this.getMailStats();
                this.componentKey += 1;
            },

            //  function to get unread message count 
            getUnreadCount(){              
                    axios
                        .get(this.$route("messaging.mail.unread_count"))
                        .then(res => {
                            this.unreadCount = res.data;
                        })     
            },

            //  function to redo unread message count when a new message is sent to the logged in user
            getUserUnreadCount(count){
                if (this.$page.auth.user.id == count.to){
                    this.getUnreadCount();
                    toastr["success"]("You have a new mail", "Incoming Message");
                }
            },
            toggleLayoutClass(className) {
                const el = document.body;
                this.isMobileOpen = !this.isMobileOpen;

                if (this.isMobileOpen) {
                    el.classList.add(className);
                } else {
                    el.classList.remove(className);
                }
            },
        },
        
        mounted () {
            /*
                ## laravel-echo method to listen to the message...
                ## ...broadcasted back from the server-side for messaging
            */
            Echo.channel('mail-message')
                .listen('MailEvent', (response) => {
                    this.getUserUnreadCount(response.messageCount);
            });
            this.getUnreadCount();
            this.getMailStats();
            eventBus.$on('showInbox', (data)=>{
                this.clicked = 4;
                this.messageId = data;
                this.getUnreadCount();
            });
            
            eventBus.$on('showSent', (data)=>{
                this.clicked = 5;
                this.messageId = data;
            }); 

            eventBus.$on('showArchive', (data)=>{
                this.clicked = 6;
                this.messageId = data;
            });
        },
    }
</script>
<style scoped>
    
</style>