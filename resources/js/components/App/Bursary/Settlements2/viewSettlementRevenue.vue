<template>
  <div>
    <VueElementLoading
      :active="regLoading"
      spinner="line-scale"
      color="var(--primary)"
    />
    <div class="row">
      <div class="col-12">
        <table
          class="table table-sm table-striped table-bordered table-hover"
          v-if="settlementDetails.data.length != 0"
        >
          <thead>
            <tr class="sticky-top bg-white">
              <th width="1%">#</th>
              <th>Revenue Code</th>
              <th>Revenue name</th>
              <th>Total_Amount &#8358;</th>
              <th>No. of Transaction</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(data, index) in settlementDetails.data" :key="index">
              <td>{{ index + 1 }}</td>
              <td>{{ data.rev_code }}</td>
              <td>{{ data.rev_name }}</td>
              <!-- where to put the button -->
              <td>
                {{ Number(data.transactions_sum).toLocaleString() }}
              </td>
              <td>
                <div>
                  <button
                    type="button"
                    @click="showTransactionDetails(data.payment_id)"
                  >
                    {{ data.transactions_count }}
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
        <div v-else>
          <div class="alert alert-warning text-center">No Record Found</div>
        </div>
        <div v-if="settlementDetails.data != ''" class="card-footer">
          <pagination
            :links="settlementDetails.links"
            v-on:fetchDataFrom="getNextPage($event)"
          >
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
    <b-modal
      id="revenue_transaction"
      size="xl"
      hide-footer
      :title="`View Revenue Transaction for ${transactionDetails[0]?.name}`"
    >
      <singleTransaction
        :my_modal="this.$bvModal"
        :transactionDetails="transactionDetails"
      />
    </b-modal>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import singleTransaction from "./singleTransaction";

export default {
  props: {
    my_modal: Object,
    settlement: Object,
  },
  components: {
    VueElementLoading,
    Pagination,
    singleTransaction,
  },
  data() {
    return {
      regLoading: false,
      settlementDetails: {},
      transactionDetails: {},
    };
  },
  methods: {
    closeMe() {
      this.my_modal.hide("view-revenue");
    },

    getNextPage(k) {
      this.fetchSettlementDetails(this.filter, k);
    },

    fetchSettlementDetails(filters = null, url = false) {
      this.regLoading = true;
      let uri = url
        ? url
        : this.$route("bursary.settlement.settlement_revenue.fetch");
      axios
        .post(uri, {
          settlement_id: this.settlement.settlement_id,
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

    showTransactionDetails(transactionId) {
      axios
        .post("/bursary/generate_invoice/get-single-transaction", {
          rev_transaction_id: transactionId,
        })
        .then((response) => {
          //   console.log(response.data, 23456789);
          this.transactionDetails = response.data;
          this.$bvModal.show("revenue_transaction");

          //   console.log(this.transactionDetails, 444);
        })
        .catch((error) => {
          console.error(error);
        })
        .finally((er) => {});
    },
  },

  mounted() {
    this.fetchSettlementDetails(this.filters);
  },
};
</script>

<style scoped></style>