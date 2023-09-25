<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Finance</li>
          <li class="breadcrumb-item active" aria-current="page">Voucher Bills</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon pe-7s-wallet icon-gradient bg-plum-plate"></i>
            Voucher Bills &nbsp;
          <b-badge href="#" variant="info" id="coa" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'coa'"
          :placement="'right'"
          title="Chart of Account Help"
          triggers="hover focus"
          :content="'This provides a point to manage Bills or Purpose for raising a voucher'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-bills />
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

import ShowBills from '@/components/App/Finance/VoucherBill/Partials/ShowBills';


library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "show-bills": ShowBills
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Finance",
                subheading: "Manage Bills or Purpose for raising a Payment Voucher",
                icon: "pe-7s-wallet icon-gradient bg-tempting-azure",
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
