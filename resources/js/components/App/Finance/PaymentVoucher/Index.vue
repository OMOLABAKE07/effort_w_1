<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page"><inertia-link :href="$route('finance')">Finance</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Payment Transactions</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon pe-7s-note2 icon-gradient bg-plum-plate"></i>
            Payment Vouchers &nbsp;
          <b-badge href="#" variant="info" id="payVoucher" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'payVoucher'"
          :placement="'right'"
          title="Payment vouchers Help"
          triggers="hover focus"
          :content="'This provides a point to manage all Payment Vouchers'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-vouchers/>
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

import ShowVouchers from '@/components/App/Finance/PaymentVoucher/Partials/ShowVouchers';


library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "show-vouchers": ShowVouchers,
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Finance",
                subheading: "Payment Vouchers",
                icon: "pe-7s-note2 icon-gradient bg-tempting-azure",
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
