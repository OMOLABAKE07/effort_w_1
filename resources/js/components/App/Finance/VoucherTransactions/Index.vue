<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
          <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page"><inertia-link :href="$route('finance')">Finance</inertia-link></li>
          <li class="breadcrumb-item active" aria-current="page">Voucher Transactions</li>
      </ol>
    </nav>
    <div class="content">
      <div class="main-card mb-3 card">
        <div class="card-header">
          <i class="header-icon pe-7s-albums icon-gradient bg-plum-plate"></i>
            Voucher Transactions &nbsp;
          <b-badge href="#" variant="info" id="voucherTrans" pill>
            <i class="fa fa-question" aria-hidden="true"></i>
          </b-badge>
        </div>
        <b-popover
          :target="'voucherTrans'"
          :placement="'right'"
          title="Voucher Transactions Help"
          triggers="hover focus"
          :content="'This provides a point to manage all transactions made for Payment Vouchers'"
        ></b-popover>
        <div class="card-body">
          <div class="row justify-content-center">
            <div class="col-md-12">
              <show-approval-vouchers />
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
import ShowApprovalVouchers from './ShowApprovalVouchers';


library.add(faTh);

export default {
    components: {
        Main,
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        "show-approval-vouchers": ShowApprovalVouchers
    },
    layout: (h, page) => h(Main, [page]),
    data(){
            return {
                heading: "Finance",
                subheading: "Voucher Transactions",
                icon: "pe-7s-albums icon-gradient bg-tempting-azure",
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
