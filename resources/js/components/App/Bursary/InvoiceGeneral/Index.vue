<template>
  <div class="container">
    <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <ViewInvoice
      :invoiceData="invoiceData"
      :student="student"
      :tenantId="tenantId"
      :key="invoiceData"
    />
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
  props: ["tenantId", "student"],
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
      title: "EDUTAMS - Chat management",
    };
  },

  // layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      invoiceData: {},
      loading: true,
    };
  },
  methods: {
    fetchInvoiceData(user_id, sessTermId) {
      this.loading = true;

      axios
        .post(
          `/bursary/invoice/${this.tenantId}/${this.student.sub_school_id}`,
          {
            user_id: this.student.user_id,
            session_term_id: this.student.session_term_id,
          }
        )
        .then((response) => {
          this.invoiceData = response.data;
          // this.compulsory_invoice = response.data.compulsory_invoice;
          // this.optional_invoice = response.data.optional_invoice;
          // this.compulsory_total = response.data.compulsory_total;
          // this.optional_total = response.data.optional_total;
          // this.total_balance = response.data.total_balance;
          // this.invoice_number = response.data.invoice_number;
          // this.nomenclature = response.data.nomenclature;
          // this.outstanding_balance = response.data.outstanding_balance;
          // this.due_balance = response.data.due_balance;
        })
        .catch((error) => {
          console.error("Error fetching invoice data:", error);
        })
        .finally(() => {
          this.loading = false;
        });
    },
  },
  mounted() {
    this.fetchInvoiceData();
  },
};
//Pusher.logToConsole=true;
</script>
