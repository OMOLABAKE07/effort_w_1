<template>
  <transition name="fade" mode="out-in">
    <div>
      <page-title
        :heading="heading"
        :subheading="subheading"
        :icon="icon"
      ></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item">
            <inertia-link :href="$route('home')">Dashboard</inertia-link>
          </li>
          <li class="breadcrumb-item">
            <inertia-link :href="$route('bursary.invoice.admin.messaging')">Invoice</inertia-link>
          </li>
          <li class="breadcrumb-item active" aria-current="page">
            Invoice Message Setup
          </li>
        </ol>
      </nav>

      <div>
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
        <div class="col-md-12" v-if="currentTab === 'tab1'">
          <div class="main-card mb-4 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header">
              <i
                class="header-icon pe-7s-display1 icon-gradient bg-plum-plate"
              ></i
              >Invoice by WhatsApp &nbsp;
              <b-badge href="#" variant="info" id="classManager" pill
                ><i class="fa fa-question" aria-hidden="true"></i
              ></b-badge>
              <b-popover
                :target="'classManager'"
                :placement="'right'"
                title="Invoice by WhatsApp"
                triggers="hover focus"
                :content="'Here allow you to choose your own preference of result layout by clicking it.'"
              >
              </b-popover>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <InvoiceWhatApp />
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-12" v-if="currentTab === 'tab2'">
          <div class="main-card mb-4 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header">
              <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i
              >Invoice by SMS &nbsp;
              <b-badge href="#" variant="info" id="classManager" pill
                ><i class="fa fa-question" aria-hidden="true"></i
              ></b-badge>
              <b-popover
                :target="'classManager'"
                :placement="'right'"
                title="Invoice by SMS"
                triggers="hover focus"
                :content="'Set the score range with the appropriate grade and remarks.Kindly note that whatever is set here is what will appear on the students result.'"
              >
              </b-popover>
              <div class="btn-actions-pane-right actions-icon-btn">
                <button
                  class="btn btn-alternate btn-lg mr-2"
                  @click="$bvModal.show('buy-unit')"
                >
                  <i class="fa fa-money mr-2"></i>Buy More Units
                </button>
                <!-- <button class="btn btn-alternate btn-lg">
                  <span class="badge badge-light mr-2">{{ unitBought }}</span>
                  Remaining Unit
                </button> -->
              </div>
            </div>
            <div class="card-body shadow-none">
              <div class="row">
                <div class="col-md-12">
                  <InvoiceSms
                    :unitBought="unitBought"
                    :getSmsSubscription="getSmsSubscription"
                  />
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-md-12" v-if="currentTab === 'tab3'">
          <div class="main-card mb-4 card">
            <VueElementLoading
              :active="loading"
              spinner="line-scale"
              color="var(--primary)"
            />
            <div class="card-header">
              <i class="header-icon pe-7s-check icon-gradient bg-plum-plate"></i
              >Invoice by Mail &nbsp;
              <b-badge href="#" variant="info" id="classManager" pill
                ><i class="fa fa-question" aria-hidden="true"></i
              ></b-badge>
              <b-popover
                :target="'classManager'"
                :placement="'right'"
                title="Invoice by Mail"
                triggers="hover focus"
                :content="'Here allow you to set standard for Exam & CA score by clicking on the action button and follow the procedure appropriately.'"
              >
              </b-popover>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="col-md-12">
                  <InvoiceMail />
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- </div> -->
    </div>
  </transition>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import InvoiceSms from "./InvoiceSms.vue";
import InvoiceMail from "./InvoiceMail.vue";
import InvoiceWhatApp from "./InvoiceWhatsapp.vue";
import Trend from "vuetrend";
import Tabs from "vue-tabs-with-active-line";

import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
const TABS = [
  {
    title: '<i class="badge badge-pill badge-primary mr-1">1</i>Invoice by WhatApp  ',
    value: "tab1",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary mr-1">2</i>Invoice by SMS ',
    value: "tab2",
    disabled: false,
  },
  {
    title: '<i class="badge badge-pill badge-primary mr-1">3</i>Invoice by Mail',
    value: "tab3",
    disabled: false,
  },
];

export default {
  props: {},
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    Tabs,
    InvoiceSms,
    InvoiceMail,
    InvoiceWhatApp,
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Invoice Message  ",
      subheading: "Manage Invoice Message",
      icon: "vsm-icon pe-7s-tools",
      currentTab: "tab1",
      loading: false,
      subschid: this.$cookies.get("current_sub_school"),
      tabs: TABS,
      currentTab: "tab1",
      value: Boolean,
      setup: String,
      unitBought: 0,
    };
  },

  methods: {
    getSmsSubscription() {
      this.loading = true;
      axios
        .get(this.$route("messaging.sms.subscription"))
        .then((res) => {
          // this.subscription = res.data;
          this.unitBought = res.data.length > 0 ? Number(res.data[0].sms_units) : 0;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch SMS Subscription ", "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    handleClick(newTab) {
      var tab = newTab.replace("tab", "");
      if (tab == "1") {
        this.currentTab = newTab;
      }
      if (tab == "2") {
        this.currentTab = newTab;
      }
      if (tab == "3") {
        this.currentTab = newTab;
      }
    },
  },

  created() {},
  mounted() {
    
    this.getSmsSubscription();
  },
};
</script>
<style scoped>
</style>
