<template>
    <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-timer icon-gradient bg-plum-plate"></i>Settlement Account  &nbsp; <b-badge href="#" variant="info" id="settle" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'settle'"
              :placement="'right'"
              title="Settlement Account"
              triggers="hover focus"
              :content="'Lorem ipsum, dolor sit amet consectetur adipisicing elit. Molestiae, esse. Minima labore doloribus quaerat aspernatur repudiandae quo laudantium veniam aperiam itaque delectus, ipsam excepturi vel saepe earum, voluptates aut error.'">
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
                @click="$bvModal.show('add-settle')"
              >
                <i class="pe-7s-edit icon-gradient bg-grow-early mr-2"></i>
                <span>Add New</span>
              </button>
            </div>
          </b-dropdown>
        </div>
        </div>
        <div class="card-body">        
          <div class="row">              
              <div class="col-md-12 table-responsive">
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th>Revenue Name</th>
                      <th>Revenue Code</th>
                      <th>Bank</th>
                      <th>Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>1</td>
                      <td>Application Fees</td>
                      <td>hkc001</td>
                      <td>GTB</td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success">Active</div>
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
                                  >
                                      <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                      <span>Edit Account</span>
                                  </button>
                              </b-dropdown>
                          </div>
                      </td>                    
                    </tr>
                  </tbody>
                </table>
              </div>
          </div>      
        </div>
        <!-- Add installment modal  -->
        <b-modal id="add-settle" hide-footer title="Add Settlement Account">
          <addsettle :my_modal="this.$bvModal"/>
        </b-modal>
      </div>
</template>

<script>
import addsettle from "./AddSettlement"
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
export default {
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon,
        addsettle,     
    },
    data(){
        return {
            Loading: false,
        }
    }
}
</script>

<style scoped>

</style>