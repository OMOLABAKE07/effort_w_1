<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-plus icon-gradient bg-plum-plate"></i>Create Homework  &nbsp; <b-badge href="#" variant="info" id="Homework" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'Homework'"
                    :placement="'right'"
                    title="Create Homework"
                    triggers="hover focus"
                    :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
                </b-popover>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <button type="submit" class="btn btn-alternate mr-3"
                        @click="$bvModal.show('create-homework')"><i class="pe-7s-plus"></i> Add Question 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <math-field virtual-keyboard-mode="manual" smart-mode="true">f(x)=\frac{-b\pm \sqrt{b^2-4ac}}{2a}</math-field>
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


export default {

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
metaInfo() {
    return {
      title: "EDUTAMS - Create Homework"
    };
  },
data () {
return {
    heading: "Create Homework",
    subheading: "Manage Homework creation",
    icon: "pe-7s-plus icon-gradient bg-happy-fisher",   
    loading: false,
}},
methods:{
   
},
watch : {
  selectedClass:function() {
        this.getSubject();
      }, 
  selectedSubj:function() {

      },   
},
mounted(){
    
},

}
</script>

<style scoped>

</style>