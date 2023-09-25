<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('result')">Result</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Uploads</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <!-- <div class="card-header">
          <i class="header-icon pe-7s-cloud-upload icon-gradient bg-plum-plate"></i>
            Result Template Two &nbsp;
          <b-badge href="#" variant="info" id="resultUploading" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div> -->
        <!-- <b-popover
          :target="'resultUploading'"
          :placement="'right'"
          title="Result Upload Help"
          triggers="hover focus"
          :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
        ></b-popover> -->
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <template-one v-if="1==2"/>
              <template-two v-if="1==2"/>
              <template-four v-if="1==2"/>
              <CaBreakDown :user="user" :schoolDetails="schoolDetails" :grades="grades" :sessTermID="sessTermId"/>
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
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import TemplateOne from './TemplateOne';
import TemplateTwo from './TemplateTwo';
import TemplateThree from './TemplateThree';
import TemplateFour from './TemplateFour';
import CaBreakDown from './CaBreakDown';

library.add(faTh);

export default {
  props:{
    user:Object,
    grades:Array,
    schoolDetails:Object,
    sessTermId: String
  },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "template-one": TemplateOne,
        "template-two": TemplateTwo,
        "template-three": TemplateThree,
        "template-four": TemplateFour,
        CaBreakDown : CaBreakDown,
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Result",
                subheading: "Upload Results for selected classes",
                icon: "pe-7s-cloud-upload icon-gradient bg-tempting-azure",
                loading: false,
                my_modal: Object,
            }
    },

    methods: {
        closeMe(param) {
        this.$bvModal.hide(param);
        },
    },
    mounted(){
      // console.log(this.user);
    }
};
</script>
<style scoped>
</style>
