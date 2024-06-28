<template>
  <div class="main-card mb-4 mt-4 card">
        <!-- <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" /> -->
        <div class="card-header">
          <i class="header-icon lnr-location icon-gradient bg-plum-plate"></i>Trips  &nbsp; <b-badge href="#" variant="primary" id="payCategory" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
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
                  @click="$bvModal.show('add-trip')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Add New Trip</span>
                </button>
              </div>
            </b-dropdown>
          </div>

        </div>
        <div class="card-body">        
          <div class="row">              
              <div class="col-md-12 ">
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="20%">Vehicle</th>
                      <th width="20%">Route</th>
                      <th width="20%">Batch</th>
                      <th width="20%">Driver</th>
                      <th width="20%">Status</th>
                      <th width="10%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td> 1 </td>
                      <td> Toyota Macho </td>
                      <td> Ode - Sagamu  </td>                      
                      <td> 1st Batch  </td>   
                      <td> Baba Oshoga  </td>   
                      <td>
                        <!-- <div class="ml-1 badge badge-pill badge-success badge-success"
                          :class="{ 'badge-success': category.status == 'active',
                                    'badge-danger': category.status == 'inactive' }"> {{category.status}} </div> -->
                        <div class="ml-1 badge badge-pill badge-success badge-success"
                         > Active </div>
                      </td>
                      <td>
                           <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                              <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                  <span slot="button-content">
                                  <font-awesome-icon icon="th" />
                                  </span>
                                  <button
                                      type="button"
                                      tabindex="0"
                                      class="dropdown-item"                                     
                                      @click="$bvModal.show('edit-trip')"
                                  >
                                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                      <span>Edit Trip</span>
                                  </button>

                                  <!--- <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="category.status == 'inactive' && userHasPermission('bursary.paycategory.status')"
                                    @click="changeCategoryStatus(category, 'active')"
                                  >
                                    <i class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"></i>
                                    <span>Activate Category</span>
                                  </button>

                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="category.status == 'active' && userHasPermission('bursary.paycategory.status')"
                                    @click="changeCategoryStatus(category, 'inactive')"
                                  >
                                    <i class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"></i>
                                    <span>Deactivate Category</span>
                                  </button> -->
                              </b-dropdown>
                            </div>
                      </td>                    
                    </tr>
                  </tbody>
                </table>
                <!-- <div v-if="categories.data == ''" class="alert alert-info text-center">
                  <b>No Vehicle</b>
                </div>               -->
              </div>
          </div>      
        </div>
         <!-- Create vehicle modal  here -->
          <b-modal id="add-trip" hide-footer>
            <template v-slot:modal-title>
              Add New Trip
              <b-badge href="#" variant="primary" id="paycategory" pill>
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
            <addTrip :my_modal="this.$bvModal"/>
          </b-modal>
          <!-- edit vehicle modal  -->
        <b-modal id="edit-trip" hide-footer>
             <template v-slot:modal-title>
             Edit Name of Vehicle
              <b-badge href="#" variant="primary" id="paycategory" pill>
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
          <editTrip :my_modal="this.$bvModal"/>
        </b-modal>        
      </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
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

import addTrip from "./Add"
import editTrip from "./Edit"
export default {
    components:{
        "font-awesome-icon": FontAwesomeIcon,
        addTrip,
        editTrip
    }
}
</script>

<style scoped>

</style>