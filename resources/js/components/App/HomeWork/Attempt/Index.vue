<template>
 <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework')">Homework</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Instructions </li>
        </ol>
    </nav>
    <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i> {{homework.title}} Instructions  &nbsp; <b-badge href="#" variant="info" id="liveClass" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'liveClass'"
                :placement="'right'"
                title="Homework"
                triggers="hover focus"
                :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
            </b-popover>
        </div>
       <div class="card-body">
           <div class="row justify-content-center mb-4 mt-4">
                <div class="col-md-4">
                    <img :src="'https://res.cloudinary.com/crownbirthltd/image/upload/v1614865535/juqfbsrawagcgxwm7lao.jpg'" alt="homework" style="width:350px; border-radius:10%">
                </div>
                <div class="col-md-6">
                    <div class="block block-rounded block-fx-shadow">
                        <div class="block-content">
                            <p  style="line-height: 1.6;"> Read the instructions carefully before you proceed 👇:</p>
                            <ul style="line-height: 1.6;">
                                <li>This homework consists of questions carefully designed to help assess your comprehension of the topics covered in the class.</li>
                                <li> Read and answer each question carefully, show work where necessary.</li>
                                <li>Your homework will be assesed by the examiner and appropriate score will be allocated to you.</li>
                                <li>When you are done answering all questions, click on the "End Homework" button on the top right of the page.</li>
                            </ul>
                            <b style="line-height: 1.6;">Remember, do your homework before the closing date ({{homework.closing_date}})</b>
                            <br><br>
                            <inertia-link class="btn btn-secondary" :href="'/homework/client/started/'+homework.id">Continue <span class="pe-7s-right-arrow"></span> </inertia-link>                          
                        </div>
                    </div>
                </div>
        </div>         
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
import Vue from "vue";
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
export default {
  props: {
    homework: Object,
  },
  components: {
    VueElementLoading,  
    PageTitle,
    VuePerfectScrollbar,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Do Homework" 
    };
  },
  data () {
    return {
    heading: "Do Homework",
    subheading:"",
    icon: "pe-7s-note2 icon-gradient bg-happy-fisher",   
    loading:false,
    tenant: {},
    loading: false,
    agent: {},
    colorScheme: "",
  }},
  methods: {
    startHomework(){
        this.$inertia.visit(this.$route("homework.student.started",73473))

    },
   getTenant() {
        this.loading = true
        axios.get(this.$route("app.tenant.details")).then((res) => {
            this.tenant = res.data.tenant;
            this.agent = res.data.agent[0];
            this.colorScheme = JSON.parse(res.data.colorScheme);   
            this.loading = false   
        });
    },
  },
  created() {
    
  },
  mounted: function () {
      this.getTenant(); 
  },

}
</script>