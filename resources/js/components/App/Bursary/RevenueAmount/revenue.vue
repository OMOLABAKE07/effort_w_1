<template>
  <div>
    <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
    <div class="row">
      <div class="col-12">

        <div class="row mt-3">
          <div class="col-md-4 d-flex flex-column mb-3">
            <div style="position: absolute; top: -18px; font-weight: 700">
              <i>From:</i>
            </div>
            <input type="date" class="form-control" v-model="filter.from" />
          </div>
          <div class="col-md-4 d-flex flex-column mb-3">
            <div style="position: absolute; top: -18px; font-weight: 700">
              <i>To:</i>
            </div>
            <input type="date" class="form-control" v-model="filter.to" />
          </div>
          <!-- <div class="col-md-4 d-flex flex-column mb-3">
            <input type="text" class="form-control" placeholder="Name or ID" v-model="filter.search" />
          </div> -->

          <div class="col-md-2 col-sm-12 btn-md mb-3 d-flex justify-content-center">
            <button class="btn btn-large btn-success" @click="searchRevenueDetails" style="font-size: 12px">
              Search
            </button>
          </div>

          <div class="col-md-2 col-sm-12 btn-md mb-3 d-flex justify-content-right">
            <button class="btn btn-large btn-alternate" @click="generateRevenueCSV" style="font-size: 12px">
              Download CSV
            </button>
          </div>
        </div>

        <table class="table table-sm table-striped table-bordered table-hover">
          <thead>
            <tr class="sticky-top bg-white">
              <th width="1%">#</th>
              <th>Transaction ID</th>
              <th>Paid By</th>
              <th>Payment Type</th>
              <th>Payment Description</th>
              <th>Amount &#8358;</th>
              <th>Transaction Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(data, index) in revenueDetails.data" :key="index">
              <td>{{ index + 1 }}</td>
              <td>{{ data.bulk_orderid }}</td>
              <td>
                <p class="mb-0">
                  <b>{{ data.lname }} {{ data.fname }} {{ data.mname }}</b>
                </p>
                <p class="mb-0">{{ data.class_name }} {{ data.arm_name }}</p>
              </td>
              <td>{{ data.payment_type }}</td>
              <td>{{ data.description }}</td>
              <td>{{ Number(data.amount_paid).toLocaleString() }}</td>
              <td>{{ data.trans_date }}</td>
            </tr>
          </tbody>
        </table>
        <div v-if="revenueDetails.data != ''" class="card-footer">
          <pagination :links="revenueDetails.links" v-on:fetchDataFrom="getNextPage($event)">
          </pagination>
        </div>
      </div>
    </div>
    <div class="d-block text-right card-footer mt-4">
      <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">
        Close
      </button>
      <!-- <button type="button" class="mr-2 btn btn-primary btn-sm">Update</button> -->
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/AppLayouts/Components/Pagination.vue";

export default {
  props: {
    student: {},
    my_modal: Object,
    revenue: {},
  },
  components: {
    VueElementLoading,
    Pagination,
  },
  data() {
    return {
      regLoading: false,
      revenueDetails: {},
      filter: {
        from: "",
        to: "",
        search: "",
      },
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("revenue_list");
    },

    searchRevenueDetails() {
      this.fetchRevenueDetails(this.filter);
    },

    getNextPage(k) {
      this.fetchRevenueDetails(this.filter, k);
    },

    fetchRevenueDetails(filters = null, url = false) {
      this.regLoading = true;
      let uri = url
        ? url
        : this.$route("bursary.revenue.revenue.revenue-amount-details");
      axios
        .post(uri, {
          payment_id: this.revenue.bursary_payment_id,
          filters: filters,
        })
        .then((res) => {
          this.revenueDetails = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally((er) => {
          this.regLoading = false;
        });
    },

    generateRevenueCSV(filters = null, url = false) {
      // this.showPrintExcelLoading = true;
      // let uri = url ? url : "/generate_invoice/revenue/generate_excel";
      // this.loading = true;

      this.regLoading = true;
      let uri = url
        ? url
        : "/bursary/generate_invoice/revenue/generate_reveneue_csv";

      axios
        .post(uri, { payment_id: this.revenue.bursary_payment_id, filters: this.filter, revenue_name: this.revenue.revenue_name }, { responseType: "blob" }) // Added missing object for config
        .then((response) => {
          var fileURL = window.URL.createObjectURL(new Blob([response.data]));
          var fileLink = document.createElement("a");

          fileLink.href = fileURL;
          fileLink.setAttribute("download", "Bursary Revenue Transaction.xlsx");
          document.body.appendChild(fileLink);

          fileLink.click();
        })
        .catch((err) => {
          console.error("Error generating Excel:", err);
          swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.regLoading = false;

        });
    },


  },
  mounted() {
    this.fetchRevenueDetails();
  },
};
</script>

<style scoped></style>
