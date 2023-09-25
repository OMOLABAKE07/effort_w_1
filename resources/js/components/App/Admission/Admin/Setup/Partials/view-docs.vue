<template>
  <div>
    <page-title :heading="heading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission')">Admission</inertia-link></li>
          <li class="breadcrumb-item"><inertia-link :href="$route('app.admission.setup')">Admission Setup</inertia-link></li>
          <li v-show="type=='admission-letter'" class="breadcrumb-item active" aria-current="page">Admission letter View</li>
          <li v-show="type=='app-instruction'" class="breadcrumb-item active" aria-current="page">Application Instruction View</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <VueElementLoading :active="docsLoading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon lnr-cog icon-gradient bg-plum-plate"></i>
            <span v-show="type=='admission-letter'">Admission Letter for {{name}}</span>
            <span v-show="type=='app-instruction'">Application Instruction for {{name}}</span>&nbsp;
          <b-badge href="#" variant="info" id="docView" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'docView'"
          :placement="'right'"
          title="View Admission documents Help"
          triggers="hover focus"
          :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'"
        ></b-popover>
        <div class="card-body">
           <div class="col-12">
                <div v-html="data" class="p-4">
                </div>
           </div> 
        </div>
        <div class="d-block text-right card-footer">
            <inertia-link class="btn btn-info btn-md mr-2" :href="$route('app.admission.setup')"> 
              Go Back
            </inertia-link>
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
import VueElementLoading from "vue-element-loading";
library.add(faTh);

export default {
    props: {
        id: Number,
        type: String,
        data: {},
        name: String
    },
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    layout: (h, page) => h(Main, [page]),
    data: () => ({
        heading: "Admission Documents View",
        // subheading: "Setup ",
        icon: "pe-7s-user icon-gradient bg-tempting-azure",
        docsLoading: false,
        my_modal: Object,
        headerName: ''
    }),

    methods: {

        closeMe(param) {
        this.$bvModal.hide(param);
        },
    },
    created () {
        
    },
    computed: {
        
    },
};
</script>
<style lang="css">
  .ql-align-center{
    text-align: center !important;
  }

  .ql-align-right{
    text-align: right !important;
  }

  .ql-align-left{
    text-align: left !important;
  }

  .ql-align-justify{
    text-align:   justify !important;
  }
</style>
