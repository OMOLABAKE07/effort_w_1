<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Application Processing</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-menu-circle icon-gradient bg-plum-plate"></i>
            Application Processing &nbsp;
          <b-badge href="#" variant="info" id="admissionProcessing" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'admissionProcessing'"
          :placement="'right'"
          title="Application Process Help"
          triggers="hover focus"
          :content="'Here is the overview of admission applications. You can view the total number of applicants, admitted, declined and pending.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-applications v-if="userHasPermission('admission.process_admission')"/>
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
import showApplications from '@/components/App/Admission/Admin/AdmissionProcessing/show-applications';

library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "show-applications": showApplications
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Application Processing",
                subheading: "Process Application for set batches",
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
