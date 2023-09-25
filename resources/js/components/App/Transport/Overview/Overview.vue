<template>
    <div class="main-card mb-4 mt-4 card">
        <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
        <div class="card-header">
          <i class="header-icon pe-7s-graph3 icon-gradient bg-plum-plate"></i>Overview  &nbsp; <b-badge href="#" variant="info" id="payCategory" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'payCategory'"
              :placement="'right'"
              title="Payment Category"
              triggers="hover focus"
              :content="'Here, you can add and edit your payment category e.g staff ward, scholarship of your preference.'">
          </b-popover>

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
                  @click="$bvModal.show('add-vehicle')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Add New Route</span>
                </button>
              </div>
            </b-dropdown>
          </div>

        </div>
        <div class="card-body">        
          <div class="row">              
              <div class="col-md-12 ">
                <table v-if="categories.data != ''" class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="40%">Trip</th>
                      <th width="50%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td> 1 </td>
                      <td> Bus Name | Drive | Route (Batch) </td>                 
                      <td>
                       <button class="btn btn-info">Student List</button>
                      </td>                                        
                    </tr>
                  </tbody>
                </table>
                <div v-if="categories.data == ''" class="alert alert-info text-center">
                  <b>No Vehicle</b>
                </div>                
              </div>
          </div>      
        </div>
         <!-- Create vehicle modal  here -->
          <!-- <b-modal id="add-vehicle" hide-footer>
            <template v-slot:modal-title>
              Add New Vehicle
              <b-badge href="#" variant="info" id="paycategory" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
            </template>
            <b-popover
              :target="'paycategory'"
              :placement="'right'"
              title="Add New Pay Category"
              triggers="hover focus"
              :content="'Here, allows you to add more payment category of your school preference.'"
            ></b-popover>
            <addVehicle :my_modal="this.$bvModal" @category-Created="getAllCategories" />
          </b-modal> -->
          <!-- edit vehicle modal  -->               
      </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import Pagination from "@/AppLayouts/Components/Pagination.vue";

import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    components: {
        VueElementLoading, 
        "font-awesome-icon": FontAwesomeIcon,  
        Pagination,    
    },
    data(){
        return {
            loading: false,
            categories:{},
            current_category:{},
        }
    },
    methods:{
      //set current category
      setCurrent(category) {
        this.current_category = category;
      },
      getNextPage(k) {
      this.getAllCategories(k);
    },
      //get all categories
      getAllCategories(url = false) {  
      this.loading = true;
      this.$emit('loading', this.loading);
      let uri = url ? url : this.$route("bursary.paycategory.get");
      axios
        .get(uri)
        .then((res) => {
          this.categories = res.data;
          this.loading = false; 
          this.$emit('loading', this.loading);
              
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        });
    },

    // Method to change category status
    changeCategoryStatus(category, status) {
      this.$swal({
        icon: "warning",
        title: "Change Category Status",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get(
              "/category/manage_status?id=" +
                category.id +
                "&status=" +
                status
            )
            .then(() => {
              this.$swal("Success", "Operation Successful", "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              });
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
    },
    },
    mounted:function(){
      this.getAllCategories();
    },
}
</script>

<style scoped>

</style>