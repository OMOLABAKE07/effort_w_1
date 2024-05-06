<template>
  <div class="container">
    <div class="mb-5">
      <button
        type="button"
        class="btn btn-secondary btn-lg"
        @click="printDemo()"
      >
        <b>PRINT INVOICE</b>
      </button>
    </div>
    <vue-easy-print tableShow ref="printAll">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
      />
      <template v-for="(invoice, i) in classInvoiceData">
        <ViewInvoice
          :invoiceData="invoice"
          :student="invoice.student"
          :tenantId="$page.tenant.id"
          :type="'per_class'"
          :key="i"
        />
      </template>
    </vue-easy-print>
    <div>
      <div class="row">
        <div class="col-sm-3"></div>
        <div class="col-sm-3"></div>
        <div class="col-sm-4"></div>
        <div class="col-sm-2">
          <button
            type="button"
            class="btn btn-secondary btn-lg"
            @click="printDemo()"
          >
            <b>PRINT INVOICE</b>
          </button>
        </div>
      </div>
    </div>
  </div>
</template>





<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle.vue";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import vueEasyPrint from "vue-easy-print";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import ViewInvoice from "./viewInvoice.vue";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode,
  faCog,
  faBusinessTime,
  faSearch,
  faStar,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode,
  faCog,
  faBusinessTime,
  faSearch,
  faStar
);

export default {
  props: ["classId", "sessTermId"],
  components: {
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "vue-easy-print": vueEasyPrint,
    Spinner,
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    ViewInvoice,
  },
  metaInfo() {
    return {
      title: "Class Invoice",
    };
  },

  // layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      classInvoiceData: {},
      loading: false,
    };
  },
  methods: {
    fetchInvoiceDataForClass(user_id, sessTermId) {
      this.loading = true;
      axios
        .post(`/bursary/generate_invoice/class_invoice/fetch`, {
          classId: this.classId,
          session_term_id: this.sessTermId,
        })
        .then((response) => {
          this.classInvoiceData = response.data;
        })
        .catch((error) => {
          console.error("Error fetching invoice data:", error);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    printDemo() {
      this.$refs.printAll.print();
    },
  },
  mounted() {
    this.fetchInvoiceDataForClass();
  },
};
//Pusher.logToConsole=true;
</script>
