<template>
  <div class="main-card card">
    <VueElementLoading
      :active="paymentLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
      <div class="card-body">
        <div class="row">
          <div class="col-sm-12">
            <div class="scroll-area-xs">
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th>Form ID</th>
                            <th>Pay Head</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Details</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>
                                AB00000123
                            </td>
                            <td>Application Fees</td>
                            <td>&#x20A6; 5000</td>
                            <td>
                                <div class="mb-2 mr-2 badge badge-pill badge-success">
                                    Paid
                                </div>
                            </td>
                            <td>10-09-2020</td>
                            <td>History</td>
                        </tr>
                    </tbody>
                </table>
            </div>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
      </div>
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
  props: {
    my_modal: Object,
  },
  components: {
    PageTitle,
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Add Session/Term",
    };
  },
  data() {
    return {
      paymentLoading: false,
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("show-pay-history");
    },
  },
  mounted: function () {
    
  },
};
</script>
<style scoped>
</style>