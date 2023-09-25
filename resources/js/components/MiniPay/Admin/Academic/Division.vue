<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
          Division/Programme Manager &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        </div>
        <b-popover :target="'classManager'"
                  :placement="'right'"
                  title="DIVISION/PROGRAMME MANAGER"
                  triggers="hover focus"
                  :content="'Here is the overview of where you manage your school divisions and programmes.'">
        </b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12 mb-3">

              <!-- <selectSubSchool /> -->

            </div>

            <div class="col-md-6" v-if="subschid != '' ">
              <Division :key="subschid" :subschid="subschid" :subschName="subschName"/>
            </div>
            <div class="col-md-6" v-if="subschid != '' ">
              <Programme :key="subschid" :subschid="subschid" :subschName="subschName"/>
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
import VueCircle from "vue2-circle-progress";
import { library } from "@fortawesome/fontawesome-svg-core";
import selectSubSchool from "@/components/App/Academic/selectSubSchool.vue";

import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import Division from "./Divisions/index";
import Programme from "./Programmes/index";

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueCircle,
    Division,
    Programme,
    selectSubSchool,
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Division / Programmes ",
    subheading: "Manage Profile Information",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    slickOptions2: {
      slidesToShow: 1,
      dots: true,
    },
    subschid: '',
    subschName: '',
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    }, 
    getSubSchol(){
          axios
              .get(this.$route("app.sub-school", this.$cookies.get("current_sub_school")))
              .then((res) => {                
                  this.subschid = res.data.id
                  this.subschName = res.data.name               
              })
              .catch((err) => {
                  swal("Error", this.getMessage('failedMessage'), "error");
              })                      
    }   
  },
  mounted : function(){
    this.getSubSchol()
  }
};
</script>
<style scoped>
</style>
