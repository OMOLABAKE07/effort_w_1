<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 card">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header">
                <i class="header-icon pe-7s-plus icon-gradient bg-plum-plate"></i>Create Quiz  &nbsp; <b-badge href="#" variant="info" id="quiz" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                <b-popover :target="'quiz'"
                    :placement="'right'"
                    title="Create Quiz"
                    triggers="hover focus"
                    :content="'Here a teacher can set a live class and Students can join a live class for their respective subjects. '">
                </b-popover>
                <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <button type="submit" class="btn btn-alternate mr-3"
                        @click="$bvModal.show('create-quiz')"><i class="pe-7s-plus"></i> Add Question 
                    </button>
                </div>
            </div>
            <div class="card-body">
                <math-field virtual-keyboard-mode="manual" smart-mode="true">f(x)=\frac{-b\pm \sqrt{b^2-4ac}}{2a}</math-field>
            </div>
        </div>
        <!-- create quiz modal  -->
        <!-- <b-modal id="create-quiz" hide-footer size="xl">
          <template v-slot:modal-title>
            Add Question
            <b-badge href="#" variant="info" id="createclass" pill>
              <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
          </template>
          <b-popover
            :target="'createclass'"
            :placement="'right'"
            title="Create Quiz"
            triggers="hover focus"
            :content="'Here allow a subject teacher to schedule a live class  and student can connect at their end.'"
          ></b-popover>
            <createQuiz :my_modal="this.$bvModal" />
        </b-modal> -->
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
// import createQuiz from "./CreateQuiz";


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
    // createQuiz
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Create Quiz"
    };
  },
data () {
return {
    heading: "Create Quiz",
    subheading: "Manage Quiz creation",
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