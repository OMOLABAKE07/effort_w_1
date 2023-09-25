<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon pe-7s-map icon-gradient bg-amy-crisp"></i>
          All Voucher Bills
        </div>

        <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-bill')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>New Payment Bill</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-4 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input type="text" @keyup.enter="searchData" v-model="filter.search" class="form-control" placeholder="Search..."/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg">
          <VueElementLoading
            :active="createBillLoading"
            spinner="line-scale"
            color="var(--primary)"
          />
          <table
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="20%">Bill / Purpose of Payment</th>
                <th width="20%">Amount (&#8358;)</th>
                <th width="10%">Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(bill, index) in bills.data" :key="bill.id">
                <td>{{index+1}}</td>
                <td>
                  {{bill.purpose}}
                </td>
                <td>{{bill.amount | toCurrency}}</td>
                <td>
                    <div
                        class="mb-2 mr-2 badge badge-pill badge-success"
                        :class="{'badge-success': bill.status == 'active',
                                'badge-danger': bill.status == 'inactive' }"
                        >{{bill.status}}
                    </div>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-bill'); setCurrentBill(bill)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit</span>
                        </button>
                      </div>
                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deleteBill(bill)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
              <tr v-if="bills.data == ''" class="text-center">
                <td colspan="5" class="container px-5 pt-3 pb-1">
                  <div class="alert alert-info">
                    <h5>No Record Found</h5>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="bills.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>
    <!-- </div> -->

    <!-- Create New Bill Modal  -->
    <b-modal size="md" id="create-bill" hide-footer title="Add New Payment Billt">
      <Create
        :my_modal="this.$bvModal"
        @bill-created="addCreated"
      />
    </b-modal>

    <!-- Edit Bill Details  -->
    <b-modal
      size="md"
      id="edit-bill"
      hide-footer
      :title="'Edit Bill Details'"
    >
      <Edit
        :my_modal="this.$bvModal"
        @bill-updated="addCreated"
        :currentbill="currentBill"
      />
    </b-modal>
  </div>
</template>
<script>
import Pagination from "@/AppLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import Create from '@/components/App/Finance/VoucherBill/Partials/Create';
import Edit from '@/components/App/Finance/VoucherBill/Partials/Edit';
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
  components: {
    VuePerfectScrollbar,
    Pagination,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    stats: Statistics,
    Create,
    Edit
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Voucher Bills Management",
    };
  },
  created() {
    this.getAllBills();
  },
  data() {
    return {
      createBillLoading: false,
      bills: {},
      filter: {
        search: "",
      },
      currentBill: {},
      stats: [
        { heading: "Total", user_type: "Parents", value: 0 },
        { heading: "Male", user_type: "Parents", value: 0 },
        { heading: "Female", user_type: "Parents", value: 0 },
      ],
      componentKey: 0,
      currentPg: false
    };
  },
  methods: {
    getAllBills(filters = null, url = false){
      this.createBillLoading = true;
      let uri = url ? url : this.$route("finance.bills.fetch");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.bills = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ['Bills']), "error");
        })
        .finally(() => {
          this.createBillLoading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllBills(this.filter, k);
      this.currentPg = k
    },
    searchData() {
      this.getAllBills(this.filter);
    },
    addCreated(data) {
      this.getAllBills(this.filter, this.currentPg);
    },
    setCurrentBill(bill) {
      this.currentBill = bill;
    },
    getParentsStats() {
      axios
        .get(this.$route("users.statistics"))
        .then((res) => {
          this.stats[0].value = res.data.data.parents;
          this.stats[1].value = res.data.data.male_parents;
          this.stats[2].value = res.data.data.female_parents;
        })
        .catch((err) => {
          swal("Error", "Unable to fetch Users Statistics ", "error");
        })
        .finally(() => {});
    },
    deleteBill(rec) {
      this.createBillLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Payment Bill",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
          axios.post(this.$route('finance.bills.delete'), rec)
            .then(({ data }) => {
                this.createBillLoading = false;
                // if(data[0]){
                //     this.$swal("Error", data[0], "error");
                // }else{
                  toastr["success"]("operation Successful", "success"); 
                //}
                this.addCreated(rec)
                this.closeMe();
            })
            .catch((err) => {
                this.createBillLoading = false;
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.createBillLoading = false;
          }
      });
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
  },
  filters: {
      toCurrency(value) {
          return Number(value).toLocaleString() ;
      }
  },
};
</script>

<style scoped>
.profile {
  color: #16181b !important;
}
.profile:hover {
  text-decoration: none !important;
}
.img {
  width: 40px;
  height: 40px;
}
</style>