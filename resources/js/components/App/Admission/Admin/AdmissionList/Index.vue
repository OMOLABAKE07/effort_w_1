<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Admission List</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
            Admission List &nbsp;
          <b-badge href="#" variant="info" id="admissionProcessing" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'admissionProcessing'"
          :placement="'right'"
          title="Admission Process Help"
          triggers="hover focus"
          :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <view-admission-list v-if="userHasPermission('admission.report')"/>
            </div>
          </div>
        </div>
        <div class="card-footer"></div>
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
import admissionList from '@/components/App/Admission/Admin/AdmissionList/admission-list';

library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "view-admission-list": admissionList
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Admissions",
                subheading: "View all admissions for your school",
                icon: "pe-7s-user icon-gradient bg-tempting-azure",
                loading: false,
                my_modal: Object,
            }
    },

    methods: {
        closeMe(param) {
        this.$bvModal.hide(param);
        },
    },
};
</script>
<style scoped>
</style>
