<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('bursary')">Bursary</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Manage Pay Category</li>
        </ol>
    </nav>
    <div class="content pt-2">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon lnr-laptop-phone icon-gradient bg-plum-plate"></i>
           Manage Student Payment Category  &nbsp;
          <b-badge href="#" variant="info" id="regManager" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'regManager'"
          :placement="'right'"
          title="Manage Pay Category"
          triggers="hover focus"
          :content="'Here, you can edit student payment category information in already created class and also view the student information, follow the process appropriately.'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-reg-students />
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
import ShowRegistered from '@/components/App/Bursary/ManagePayCategory/Show-registered';

library.add(faTh);

export default {
  components: {
    Main,
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    "show-reg-students": ShowRegistered
  },
  layout: (h, page) => h(Main, [page]),
  data: () => ({
    heading: "Manage Payment Category",
    subheading: "Manage Payment Category for Registered Students",
    icon: "pe-7s-user icon-gradient bg-tempting-azure",
    loading: false,
    my_modal: Object,
  }),

  methods: {
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
};
</script>
<style scoped>
</style>
