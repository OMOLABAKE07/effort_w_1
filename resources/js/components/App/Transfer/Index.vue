<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-repeat icon-gradient bg-plum-plate"></i>Student Transfers   &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover>

          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
              <span slot="button-content">
                <font-awesome-icon icon="th" />
              </span>
              <div>
                <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                  @click="transferInstruction"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Initiate Transfer</span>
                </button>
              </div>
            </b-dropdown>
          </div>

        </div>
        <div class="card-body">
            <showtransfered/>
        </div>
        </div>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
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
import showtransfered from "./ShowTransfered";


export default {
components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
    showtransfered,
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Student Transfer"
    };
  },
data () {
return {
    heading: "Student Transfer",
    subheading:"Manage Student Transfers",
    icon: "header-icon pe-7s-repeat icon-gradient bg-plum-plate",   
    loading:false,
}},
methods:{
transferInstruction(){
    this.$inertia.visit(this.$route("transfer.student.instruction"))
}
},

mounted(){
    
},

}
</script>

<style scoped>

</style>