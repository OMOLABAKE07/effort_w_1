<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-repeat icon-gradient bg-plum-plate"></i>Student Transfer   &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover>
        </div>
        <div class="card-body">
            <div class="container ">
                <div class="row">
                    <div class="col-md-12">
                        <div class="jumbotron justify-content-center p-5 bg-success">
                            <div class="card shadow p-3 bg-white rounded px-4 py-4">
                                <h4><b>Transfer instructions.</b></h4>
                                <h6>
                                    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                                    Distinctio voluptates sapiente eveniet error maxime rerum 
                                    quaerat saepe! Sunt quisquam assumenda, eos cumque ducimus 
                                    vel voluptates labore aliquid veniam officia quis cupiditate, 
                                    totam tenetur cum unde porro odio dolorem et amet veritatis eum. 
                                    Sint quis libero ullam voluptates adipisci inventore obcaecati.
                                    Sunt quisquam assumenda, eos cumque ducimus 
                                    vel voluptates labore aliquid veniam officia quis cupiditate, 
                                    totam tenetur cum unde porro odio dolorem et amet veritatis eum. 
                                    Sint quis libero ullam voluptates adipisci inventore obcaecati.
                                </h6>
                                <h6><b>The following are guidelines for Students/Pupils Transfer:</b></h6>
                                <ol>
                                    <li>Lorem ipsum dolor sit amet,  harum </li>
                                    <li>itaque placeat, perferendis cum fuga quaerat.</li>
                                    <li>Iure voluptatem veniam error veritatis re</li>
                                    <li> pellat. Quia quas accusantium, natus provi</li>
                                    <li> elit.dent inventore necessitatibus, exercita</li>
                                    <li>consectetur adipisicingtionem quasi</li>
                                    <li>lorem nnbbvvvngres hgrfsghjns.</li>
                                </ol>
                                <p class="initiate">Click on the Initiallize button to proceed to filling transfer form.</p>
                                <div class="row">
                                    <div class="col-md-9">
                                        <div></div>
                                    </div>
                                    <div class="col-md-3 mt-4">
                                        <button type="button" class="btn btn-outline-danger" @click="back">Back</button>
                                        <button type="button" class="btn btn-outline-success" @click="transferApplication">Initiate Transfer Process</button>
                                    </div>
                                </div>
                            </div>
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
back(){
    this.$inertia.visit(this.$route("transfer.student.index"))
},
transferApplication(){
    this.$inertia.visit(this.$route("transfer.student.application"))
}
},

mounted(){
    
},

}
</script>

<style scoped>

</style>