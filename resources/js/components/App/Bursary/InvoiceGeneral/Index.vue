<template>
  <div class="container">
    <div class="card">
      <div class="card-body">
        <!--  -->
        <vue-easy-print tableShow ref="easyPrint">
          <!-- creating page for generating invoice 04/15/2024 -->
          <div class="container-fluid card bodyColor">
            <div class="container">
              <div class="row">
                <div class="col-md-2 col-sm-3">
                  <img
                    :src="student.school_image"
                    alt="image"
                    width="75%"
                    style="border-radius: 10px"
                  />
                </div>
                <div class="col-md-10 col-sm-9 media">
                  <div>
                    <b
                      ><p class="potter">{{ student.sub_sch_name }}</p>
                      <p class="plot text-center">
                        {{ student.sub_sch_address }}
                      </p>
                      <p class="plot">
                        <i
                          class="lnr-envelope text-dark opacity-8 small-icon"
                        ></i>
                        <span class="mr-4"> {{ student.sub_sch_email }}</span>
                        <i class="lnr-phone text-dark opacity-8 small-icon"></i>
                        <span>{{ student.sub_sch_phone }} </span>
                      </p>
                    </b>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-3 mediaTerm">
            <h1>
              <b>{{ student.sesname }} {{ student.term_name }} Invoice</b>
            </h1>
          </div>

          <!-- learner details, info and invoice number -->
          <div class="container-fluid mediaLearner">
            <div class="row">
              <div class="col-md-6 col-sm-5">
                <h3><b>Learner Details</b></h3>
                <h4>
                  {{ student.lname }} {{ student.fname }} {{ student.mname }}
                </h4>
                <h4>
                  <b>Class:</b> {{ student.class_name }} {{ student.arm_name }}
                </h4>
              </div>

              <div class="col-md-2 col-sm-3"></div>
              <div class="col-md-4 col-sm-4">
                <h3>
                  <b>Invoice Number:</b>
                  {{ invoice_number }}
                </h3>
                <!-- <h4><b>Issue Date:</b> {{ currentDate }}</h4>
              <h4><b>Due Date: </b> May 2 2023</h4> -->
                <h4>
                  <b
                    >Balance Due:
                    <span class="font">{{
                      Number(due_balance).toLocaleString()
                    }}</span>
                  </b>
                </h4>
              </div>
            </div>
          </div>
          <!-- for the button above the table -->
          <div class="container">
            <div class="row">
              <div class="col-md-6 col-sm-7">
                <a
                  :href="`https://${tenantId}.edutams.net/bursary/payment/info`"
                  target="_blank"
                  class="btn btn-primary btn-lg hide-on-print"
                >
                  <b>PROCEED TO PAY</b>
                </a>

                <button
                  type="button"
                  class="btn btn-secondary btn-lg hide-on-print"
                  @click="printDemo()"
                >
                  <b>PRINT INVOICE</b>
                </button>
              </div>
              <div class="col-md-4 col-sm-1"></div>
              <div class="col-md-2 col-sm-4">
                <a
                  :href="`https://${tenantId}.edutams.net/bursary/payment/info`"
                  target="_blank"
                  class="btn btn-primary btn-lg hide-on-print"
                >
                  <b>UPDATE INVOICE</b>
                </a>
              </div>
            </div>
          </div>

          <table class="table text-center">
            <thead>
              <tr>
                <th scope="col" style="width: 84%">
                  <b>OUTSTANDING BALANCE</b>
                </th>
                <th scope="col" style="width: 16%">
                  {{ Number(outstanding_balance).toLocaleString() }}
                </th>
              </tr>
            </thead>
          </table>

          <!-- the table  -->
          <table class="table text-center mediaTable">
            <thead>
              <tr>
                <th scope="col"><b>PAYMENT TYPE</b></th>
                <th scope="col"><b>PAYMENT ITEMS</b></th>
                <th scope="col"><b>PAYABLE</b></th>
                <th scope="col"><b>PAID</b></th>
                <th scope="col"><b>BALANCE</b></th>
              </tr>
            </thead>
            <tbody>
              <!-- for the compulsory payment rows and colums and first total -->

              <template v-for="(compulsory, i) in compulsory_invoice">
                <tr
                  v-if="
                    i == 0 ||
                    compulsory.schedule_info.paymentname.pay_option !==
                      compulsory_invoice[i - 1].schedule_info.paymentname
                        .pay_option
                  "
                  :key="compulsory.id"
                >
                  <th
                    scope="row"
                    class="sideWord"
                    :rowspan="compulsory_invoice.length"
                  >
                    COMPULSORY
                  </th>
                  <td>{{ compulsory.schedule_info.paymentname.name }}</td>
                  <td>
                    {{ Number(compulsory.schedule_amount).toLocaleString() }}
                  </td>
                  <td>{{ Number(compulsory.paid_amount).toLocaleString() }}</td>
                  <td>{{ Number(compulsory.balance).toLocaleString() }}</td>
                </tr>
                <tr v-else :key="`schedule-${compulsory.id}`">
                  <!-- <th scope="row" class="sideWord"></th> -->
                  <td>{{ compulsory.schedule_info.paymentname.name }}</td>
                  <td>
                    {{ Number(compulsory.schedule_amount).toLocaleString() }}
                  </td>
                  <td>{{ Number(compulsory.paid_amount).toLocaleString() }}</td>
                  <td>{{ Number(compulsory.balance).toLocaleString() }}</td>
                </tr>
              </template>
              <tr>
                <td></td>
                <td><b>TOTAL</b></td>
                <td>
                  <b>{{
                    Number(compulsory_total.schedule_amount).toLocaleString()
                  }}</b>
                </td>
                <td>
                  <b>{{
                    Number(compulsory_total.paid_amount).toLocaleString()
                  }}</b>
                </td>
                <td>
                  <b>{{ Number(compulsory_total.balance).toLocaleString() }}</b>
                </td>
              </tr>
              <!--  -->
              <template v-for="(optional, i) in optional_invoice">
                <tr
                  v-if="
                    i == 0 ||
                    optional.schedule_info.paymentname.pay_option !==
                      optional_invoice[i - 1].schedule_info.paymentname
                        .pay_option
                  "
                  :key="optional.id"
                >
                  <th
                    scope="row"
                    class="sideWord"
                    :rowspan="optional_invoice.length"
                  >
                    OPTIONAL
                  </th>
                  <td>{{ optional.schedule_info.paymentname.name }}</td>
                  <td>
                    {{ Number(optional.schedule_amount).toLocaleString() }}
                  </td>
                  <td>{{ Number(optional.paid_amount).toLocaleString() }}</td>
                  <td>{{ Number(optional.balance).toLocaleString() }}</td>
                </tr>
                <tr v-else :key="`schedule-${optional.id}`">
                  <!-- <th scope="row" class="sideWord"></th> -->
                  <td>{{ optional.schedule_info.paymentname.name }}</td>
                  <td>
                    {{ Number(optional.schedule_amount).toLocaleString() }}
                  </td>
                  <td>{{ Number(optional.paid_amount).toLocaleString() }}</td>
                  <td>{{ Number(optional.balance).toLocaleString() }}</td>
                </tr>
              </template>
              <tr v-if="optional_invoice.length > 0">
                <td></td>
                <td><b>TOTAL</b></td>
                <td>
                  <b>
                    {{
                      Number(optional_total.schedule_amount).toLocaleString()
                    }}</b
                  >
                </td>
                <td>
                  <b>{{
                    Number(optional_total.paid_amount).toLocaleString()
                  }}</b>
                </td>
                <td>
                  <b>{{ Number(optional_total.balance).toLocaleString() }}</b>
                </td>
              </tr>
            </tbody>
          </table>

          <!-- for the second table -->

          <table class="table text-center">
            <thead>
              <tr>
                <th scope="col" style="width: 84%"><b>TOTAL BALANCE</b></th>
                <th scope="col" style="width: 16%">
                  <b>{{ Number(total_balance).toLocaleString() }}</b>
                </th>
              </tr>
            </thead>
          </table>

          <!-- last card of the page -->

          <div class="card lastCard mediaLastCard">
            <div class="card-body">
              <div class="row">
                <div class="col-md-4" style="position: relative">
                  <img
                    style="
                      position: absolute;
                      bottom: 0;
                      left: 50%;
                      transform: translateX(-50%);
                    "
                    :src="nomenclature.signature"
                    class="img-fluid"
                    alt="Head of School's Signature"
                    height="100"
                    width="100"
                  />
                  <h3 style="position: relative; z-index: 1">
                    <b>ISSUED BY:</b>
                  </h3>
                  <h4 style="position: relative; z-index: 1">
                    <b>{{ this.student.sub_sch_name }}</b>
                  </h4>
                </div>

                <!-- <div
                class="col-md-8 d-flex justify-content-center align-items-center"
              >
                <h2><b>Make Payment Via School Portal</b></h2>
              </div> -->
              </div>
            </div>
          </div>
        </vue-easy-print>

        <!-- button after the last card -->

        <div class="container">
          <div class="row">
            <div class="col-md-2 col-sm-4">
              <a
                :href="`https://${tenantId}.edutams.net/bursary/payment/info`"
                target="_blank"
                class="btn btn-primary btn-lg"
              >
                <b>UPDATE INVOICE</b>
              </a>
            </div>
            <div class="col-md-4 col-sm-1"></div>
            <div class="col-md-6 text-md-right col-sm-7">
              <a
                :href="`https://${tenantId}.edutams.net/bursary/payment/info`"
                target="_blank"
                class="btn btn-primary btn-lg"
              >
                <b>PROCEED TO PAY</b>
              </a>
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
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Chat management",
    };
  },

  // layout: (h, page) => h(Main, [page]),

  data: function () {
    return {
      loading: false,
      icon: "vsm-icon pe-7s-share",
      search: "",
      heading: "Chats",
      subheading: "This where to manage all Agent Chats",
      isMobileOpen: false,
      users: Object,
      receiver_user: null,
      user_name: null,
      clickStatus: false,
      messages: [],
      user: null,
      chatBtn: false,
      showCheckBox: null,
      trashButton: false,
      cancelStatus: null,
      isChecked: null,
      compulsory_invoice: [],
      optional_invoice: [],
      compulsory_total: {},
      optional_total: {},
      currentDate: "",
      total_balance: {},
      subschool: {},
      invoice_number: {},
      nomenclature: {},
      outstanding_balance: {},
      due_balance: {},
    };
  },
  methods: {
    fetchInvoiceData(user_id, sessTermId) {
      axios
        .post(
          `/bursary/invoice/${this.tenantId}/${this.student.sub_school_id}`,
          {
            user_id: this.student.user_id,
            session_term_id: this.student.session_term_id,
          }
        )
        .then((response) => {
          this.compulsory_invoice = response.data.compulsory_invoice;
          this.optional_invoice = response.data.optional_invoice;
          this.compulsory_total = response.data.compulsory_total;
          this.optional_total = response.data.optional_total;
          this.total_balance = response.data.total_balance;
          this.invoice_number = response.data.invoice_number;
          this.nomenclature = response.data.nomenclature;
          this.outstanding_balance = response.data.outstanding_balance;
          this.due_balance = response.data.due_balance;
          console.log(response.data, 456789);
        })
        .catch((error) => {
          console.error("Error fetching invoice data:", error);
        })
        .finally(() => {
          this.loading = false;
        });
    },
    printDemo() {
      const buttons = document.querySelectorAll(".hide-on-print");
      buttons.forEach((button) => {
        button.style.display = "none";
      });
      this.$refs.easyPrint.print();
    },
  },
  computed: {},
  mounted() {
    this.fetchInvoiceData();
  },
};
//Pusher.logToConsole=true;
</script>

   <style scoped>
/* this will affect the first card that carry the school name and logo */
.bodyColor {
  background-color: #a4acb442;
}

.potter {
  font-size: 25px;
  /* line-height: 1px; */
  /* word-spacing: 10px; */
  font-weight: 900;
}

.plot,
.gra {
  font-size: 23px;
  font-weight: 900;
}

/* for the first table */
table,
thead,
th,
td {
  border: 2px solid black;
  border-collapse: collapse;
}

/* last card */
.lastCard {
  background-color: #a4acb442;
}

/* this will affect the word or text on the left side of the table */
.sideWord {
  font-size: 20px;
  align-content: center;
}

/* for the second table , and it also take effect on the first table*/
table thead tr th {
  border: 2px solid black;
  border-collapse: collapse;
}
.font {
  font-size: 30px;
}

@media print {
  .mediaLearner {
    float: left;
  }

  .mediaTerm h1 {
    font-size: 20px;
  }

  .mediaLearner h3,
  .mediaLearner h4 {
    display: block;
    font-size: 15px !important;
  }

  .mediaLastCard {
    padding-top: 0px;
    float: left;
    width: 100%;
    clear: both;
  }
  .media p,
  span {
    font-size: 12px;
  }
  .col-md-2 img {
    width: 75%;
  }
  .container .row {
    width: 100%;
  }
  .font {
    font-size: 25px;
  }
}
</style>
