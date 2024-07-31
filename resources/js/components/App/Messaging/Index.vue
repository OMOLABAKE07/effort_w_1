<template>
    <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Messaging</li>
        </ol>
        </nav>
        <div class="pt-4">
            <tabs
            :tabs="tabs"
            :currentTab="currentTab"
            :wrapper-class="'body-tabs shadow-tabs'"
            :tab-class="'tab-item'"
            :tab-active-class="'tab-item-active'"
            :line-class="'tab-item-line'"
            @onClick="handleClick"
            />
        </div>
        <div class="content">
            <div  v-if="(currentTab === 'tab1') && (userHasPermission('messaging.create_mail'))" class="col-12">
                <div class="main-card mb-3 card">
                    <div class="card-header">
                        <i class="header-icon pe-7s-mail icon-gradient bg-primary"></i>
                            Mail Box &nbsp;
                        <b-badge href="#" variant="primary" id="mailBox" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                    </div>
                    <b-popover
                        :target="'mailBox'"
                        :placement="'right'"
                        title="Mail Box Help"
                        triggers="hover focus"
                        :content="'Here, you can send and receive e-mails.'"
                    ></b-popover>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <mailbox v-if="userHasPermission('messaging.create_mail')"/>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"></div>
                </div>
            </div>
            <div class="col-12" v-if="(currentTab === 'tab2') && (userHasPermission('messaging.view_chat'))">
                <div class="main-card mb-3 card">
                    <div class="card-header">
                        <i class="header-icon pe-7s-comment icon-gradient bg-primary"></i>
                            Chats &nbsp;
                        <b-badge href="#" variant="primary" id="chats" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                    </div>
                    <b-popover
                        :target="'chats'"
                        :placement="'right'"
                        title="Chat Help"
                        triggers="hover focus"
                        :content="'You can initiate chats between parents and teachers'"
                    ></b-popover>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <chat-index v-if="userHasPermission('messaging.view_chat')"/>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"></div>
                </div>
            </div>
            <div class="col-12" v-if="(currentTab === 'tab3') && userHasPermission('messaging.create_sms')">
                <div class="main-card mb-3 card">
                    <div class="card-header">
                        <i class="header-icon pe-7s-comment icon-gradient bg-primary"></i>
                            SMS &nbsp;
                        <b-badge href="#" variant="primary" id="sms" pill>
                            <i class="fa fa-question" aria-hidden="true"></i>
                        </b-badge>
                        <div class="btn-actions-pane-right actions-icon-btn">
                            <button class="btn btn-dark btn-lg mr-2" @click="$bvModal.show('transaction-history')"><i class="fa fa-money mr-2"></i>Transaction History</button>
                            <button class="btn btn-primary btn-lg mr-2" @click="$bvModal.show('buy-unit')"><i class="fa fa-money mr-2"></i>Buy More Units</button>
                            <button class="btn btn-alternate btn-lg"><span class="badge badge-light mr-2">{{unitBought}}</span> Remaining Unit</button>  
                        </div>
                    </div>
                    <b-popover
                        :target="'sms'"
                        :placement="'right'"
                        title="SMS Help"
                        triggers="hover focus"
                        :content="'Send Short Messages'"
                    ></b-popover>
                    <div class="card-body">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                               <show-sms @unitbought="unitBought" @message-sent="calculateBalance" v-if="userHasPermission('messaging.create_sms')"/> 
                            </div>
                        </div>
                    </div>
                    <!-- <div class="card-footer"></div> -->
                </div>
            </div>
        </div>

        <!-- Transaction History Modal  -->
        <b-modal size="xl" hide-header-close no-close-on-backdrop id="transaction-history" hide-footer :title="'Sms Transaction History'">
            <transaction-history :sms_modal="this.$bvModal"/>
        </b-modal>

        <!-- Buy More Units Modal  -->
        <b-modal size="md" id="buy-unit" hide-footer :title="'Buy More SMS Units'">
            <buy-unit :my_modal="this.$bvModal"/>
        </b-modal>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Tabs from 'vue-tabs-with-active-line';
import Slick from "vue-slick";
import mailbox from '@/components/App/Messaging/Mails/mailbox';
import Index from '@/components/App/Messaging/Chat/Index';
import showSms from '@/components/App/Messaging/SMS/show-sms';
import buyUnit from '@/components/App/Messaging/SMS/buy-unit';
import transactionHistory from '@/components/App/Messaging/SMS/transactionHistory';


library.add(faTh);

const TABS = [{
    title: '<i class="badge badge-pill badge-primary">1</i>  Mail.',
    value: 'tab1',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">2</i>  Chats.',
    value: 'tab2',
    disabled: false,
  }, {
    title: '<i class="badge badge-pill badge-primary">3</i>  SMS.',
    value: 'tab3',
    disabled: false,
  }];

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    "chat-index": Index,
    "show-sms": showSms,
    "transaction-history": transactionHistory,
    "buy-unit": buyUnit,
    Tabs,
    Slick,
    mailbox
  },
  layout: (h, page) => h(Main, [page]),
  data (){
        return {
            loading: false,
            heading: "Messaging",
            subheading: "Send messages from here",
            icon: "pe-7s-mail icon-gradient bg-primary",
            loading: false,
            my_modal: Object,
            sms_modal: Object,
            tabs: TABS,
            currentTab: 'tab1',
            slickOptions2: {
                slidesToShow: 1,
                dots: true,
            },
            subscription:{},
            unitBought: 0
        }
  },

  methods: {
    handleClick(newTab) {
        var tab = newTab.replace('tab', '')
        if(tab == '1'){
            this.currentTab = newTab;       
        }  
        if(tab == '2'){
            this.currentTab = newTab; 
        } 
        if(tab == '3'){
            this.currentTab = newTab; 
        }
    },
    getSmsSubscription(){
        this.loading = true;
        axios
          .get(this.$route("messaging.sms.subscription"))
          .then((res) => {
              this.subscription = res.data;
              this.unitBought = res.data.length > 0 ? res.data[0].sms_units : 0;
          })
          .catch((err) => {
            swal("Error", "Unable to fetch SMS Subscription ", "error");
          })
          .finally(() => {
            this.loading = false;
          });
    },
    calculateBalance(data){
        this.unitBought -= data;
        if (this.unitBought <= 0){
            this.unitBought = 0
        }
    },
    closeMe(param) {
        this.$bvModal.hide(param);
    },
  },
  created() {
        this.getSmsSubscription();
        eventBus.$on('unit-bought', (data)=>{
            this.getSmsSubscription();
        });
  },
  watch:{
      unitBought(){
          eventBus.$emit('show-bought', this.unitBought);
      }
  }
};
</script>
<style scoped>
</style>
