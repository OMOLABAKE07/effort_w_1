<template>
  <div>
    <page-title
      :heading="heading"
      :subheading="subheading"
      :icon="icon"
    ></page-title>
    <transition name="fade" mode="out-in">
    </transition>

    <transition name="fade" mode="out-in">
      <div class="row">
        <div class="col-sm-12">
          <!-- <div class="mb-3 card"> -->
              <!-- <div class="card-body"> -->
               <div class="card-body">
                    <div class="row">
                    <div class="col-md-6 mb-2">
                        <ManageAwards />
                    </div>
                    <div class="col-md-6 mb-2">
                        <ManageAwardApplicants />
                    </div>
                    </div>
                </div>
            <!-- </div> -->
          <!-- </div> -->
        </div>
      </div>
    </transition>
  
   
  </div>
</template>

<script>
import toastr from "toastr";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import { library } from '@fortawesome/fontawesome-svg-core'
import VueElementLoading from "vue-element-loading";
// import ManageAwardApplicants from "./ManageAwardApplicants/Index.vue";
// import ManageAwards from "./ManageAwards/Index.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from '@fortawesome/free-solid-svg-icons'
import { FontAwesomeIcon } from '@fortawesome/vue-fontawesome'
library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
)


export default {
  components: {
    Pagination,VueElementLoading,
    'font-awesome-icon': FontAwesomeIcon,ManageAwardApplicants,PageTitle,
  },
  computed: {},
  mounted() {
      
  },
  data() {
    return {
      heading:"Manage Awards and Applicants",
      icon: 'pe-7s-piggy icon-gradient bg-tempting-azure',
      subheading:"",
     
    };
  },
  methods: {
  },
  layout: (h, page) => h(Main, [page]),
}
</script>

<style></style>
