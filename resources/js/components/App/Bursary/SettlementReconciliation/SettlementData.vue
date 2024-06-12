<template>
  <div>
    <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
    <div class=" btn-actions-pane-right text-capitalize actions-icon-btn" style="text-align: right;">
      <button @click="downloadExcelButton" class="btn btn-primary ">Download Excel</button>
    </div>
    <div class="row">
      <div class="col-12">
        <table class="table table-sm table-striped table-bordered table-hover" v-if="settlementDetails.length != 0">
          <thead>
            <tr class="sticky-top bg-white">
              <th width="1%">#</th>
              <th>Transaction ID</th>
              <th>Paid By</th>
              <th>Payment Description</th>
              <th>Amount &#8358;</th>
              <th>Transaction Date</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(data, index) in settlementDetails.data" :key="index">
              <td>{{ index + 1 }}</td>
              <td>{{ data.bulk_orderid }}</td>
              <td>
                <p class="mb-0">
                  <b>{{ data.lname }} {{ data.fname }} {{ data.mname }}</b>
                </p>
                <p class="mb-0">{{ data.class_name }} {{ data.arm_name }}</p>
              </td>
              <td>{{ data.description }}</td>
              <td>{{ Number(data.amount_paid).toLocaleString() }}</td>
              <td>{{ data.trans_date }}</td>
            </tr>

          </tbody>
        </table>
        <div v-if="settlementDetails.data != ''" class="card-footer">
          <pagination :links="settlementDetails.links" v-on:fetchDataFrom="getNextPage($event)">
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
    setSettlement: {},
  },
  components: {
    VueElementLoading,
    Pagination,
  },
  data() {
    return {
      regLoading: false,
      settlementDetails: {},
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("settlement-list");
    },

    getNextPage(k) {
      this.fetchSettlementDetails(this.filter, k);
    },


    fetchSettlementDetails(filters = null, url = false) {
      this.regLoading = true;
      let uri = url
        ? url
        : this.$route("bursary.revenue.revenue.revenue-amount-details");
      axios
        .post(uri, {
          payment_id: this.setSettlement.bursary_payment_id,
          filters: filters,
        })
        .then((res) => {
          this.settlementDetails = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally((er) => {
          this.regLoading = false;
        });
    },
    downloadExcelButton(filters = null, url = false) {
      this.showPrintExcelLoading = true;
      let uri = url ? url : this.$route("fetch.settlement.excel");

      axios
        .post(uri, { filters: this.filter, payment_id: this.setSettlement.bursary_payment_id }, { responseType: "blob" })
        .then((response) => {
          // Create a blob URL for the Excel file
          const fileURL = window.URL.createObjectURL(new Blob([response.data]));

          // Create a link element to trigger the download
          const fileLink = document.createElement("a");
          fileLink.href = fileURL;
          fileLink.setAttribute("download", "settlementReconciliation.xlsx");
          document.body.appendChild(fileLink);

          // Trigger the download
          fileLink.click();

          // Clean up after download
          document.body.removeChild(fileLink);
          window.URL.revokeObjectURL(fileURL);

          // Show success message
          toastr["success"](this.getMessage('SuccessMessage'), "Success");
        })
        .catch((err) => {
          console.error("Error generating Excel:", err);
          swal("Error", err.response.data.message || "An error occurred while generating Excel.", "error");
        })
        .finally(() => {
          this.showPrintExcelLoading = false;
          this.loading = false; // Reset loading state
        });
    },
    fetchOutstandingSettlementDetails(filters = null, url = false) {
      this.regLoading = true;
      let uri = url
        ? url
        : this.$route("bursary.revenue.revenue.revenue-amount-details");
      axios
        .post(uri, {
          payment_id: this.setSettlement.bursary_payment_id,
          filters: filters,
        })
        .then((res) => {
          this.settlementDetails = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch Data ", "error");
        })
        .finally((er) => {
          this.regLoading = false;
        });
    },

  },
  mounted() {
    this.fetchSettlementDetails();
  },
};
</script>

<style scoped></style>