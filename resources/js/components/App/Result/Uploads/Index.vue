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
        <div class="card-header">
          <i class="header-icon pe-7s-cloud-upload icon-gradient bg-plum-plate"></i>
            Result Upload &nbsp;
          <b-badge href="#" variant="info" id="resultUploading" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'resultUploading'"
          :placement="'right'"
          title="Result Upload Help"
          triggers="hover focus"
          :content="'Here give you the opportunity to upload your result after you have select the right subject, click on the action button to download the sample then upload the same sample.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-uploaded />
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
import ShowUploaded from './Show-uploaded';

library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "show-uploaded": ShowUploaded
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
};
</script>
<style scoped>
</style>
