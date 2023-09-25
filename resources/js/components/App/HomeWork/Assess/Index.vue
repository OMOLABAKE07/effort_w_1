<template>
  <transition name="fade" mode="out-in">
    <div>      
      <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework')">Homework</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('homework.admin.bank')">Homework Bank</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page"> Assess Homework</li>
        </ol>
        </nav>  
        <div class="main-card mb-4 mt-4 card" > 
           <div class="card-header">
            <i class="header-icon pe-7s-pen icon-gradient bg-plum-plate"></i> Assess Homework  
          </div>
          <div class="card-body"  v-if="userHasPermission('homework.admin.create.bank')">            
            <div class="row">
              <div class="col-12 col-md-12">
                <table
                class="align-middle mb-0 table table-borderless table-striped table-hover"
              >
                <thead>
                  <tr>
                    <th class="text-center">#</th>
                    <th class="text-center">Photo</th>
                    <th class="text-center">FullName</th>
                    <th class="text-center">Reg No</th>
                    <th class="text-center">No. of questions Attempted</th>
                    <th class="text-center">Score</th>
                    <th class="text-center">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="(an, index) in answers" :key="index">
                    <td class="text-center text-muted">{{index + 1}} </td>
                     <td class="text-center">
                      <img style="width:40px"
                        class="img-fluid rounded-circle"
                        :src="an.image"
                        alt="Image"
                      />
                    </td>
                    <td class="text-center">
                      {{an.lname}} {{an.fname}} 
                    </td>
                    <td class="text-center">
                      {{an.user_id}}  
                    </td>
                    <td class="text-center">
                      {{an.count}}  
                    </td>
                    <td v-if="an.mark_status == true" class="text-center">
                      <div class="ml-1 badge badge-pill badge-info"
                            >Not Assesed</div> 
                    </td>
                    <td v-else class="text-center">
                      {{an.sum}}
                    </td>
                    <td class="text-center">
                      <button class="btn btn-alternate mr-3" @click="awardMark(an.id , an.h_id)"><i class="pe-7s-plus"></i>
                         Award Mark </button> 
                    </td>
                  </tr>
                </tbody>
              </table>
              </div>
            </div>
          </div>
        </div>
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
import Trend from "vuetrend";
import { Inertia } from '@inertiajs/inertia';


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
    answers:Array
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
  },
  layout: (h, page) => h(Main, [page]),
  data () {
    return {
    heading: "Assess Homework",
    subheading:
      "",
    icon: "vsm-icon pe-7s-tools",
    currentTab: 'tab1',  
    subschool: {},
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    SSLoading: false,
    subschid: this.$cookies.get("current_sub_school"),
  }},

  methods: {
    awardMark(user_id, h_id){
      Inertia.visit("/homework/admin/assess/user/"+user_id+"/"+ h_id);
    }
  },
  mounted : function(){
  },   
};
</script>
<style scoped>

</style>
