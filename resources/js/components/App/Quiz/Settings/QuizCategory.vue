<template>
  <div>
    <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-ribbon icon-gradient bg-plum-plate"></i>Quiz Category  &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover>

          <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
              <span slot="button-content">
                <font-awesome-icon icon="th" />
              </span>
              <div>
                <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                  @click="$bvModal.show('add-category')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Add Quiz Category</span>
                </button>
              </div>
            </b-dropdown>
          </div>

        </div>
        <div class="card-body">  
          <!-- <div class="row mb-3">
            <div class="col-md-6 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Name Filter</span>
                </div>
                <input
                  type="text"
                  placeholder
                  class="form-control"
                />
              </div>
            </div>
          </div> -->

          <div class="row p-3">              
              <!-- <div class="col-md-12 table-responsive"> -->
                <!-- <div v-if="categories == ''"
                 class="alert alert-info text-center">
                  <b>No Record</b>
                </div> -->
                <div class="center" v-if="categories == ''">
                  <button class="btn btn-primary btn-lg" @click="syncStyle">Sync Configuration </button>
                </div>
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
                  v-if="categories != ''" >
                  <thead>
                    <tr>
                      <th width="4%">#</th>
                      <th width="74%">Name</th> 
                      <th width="15%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(cat, index) in categories" :key="index">
                      <td> {{index + 1}} </td>
                      <td> {{cat.name}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success" 
                          :class="{ 'badge-success': cat.status == 'active',
                                    'badge-danger': cat.status == 'inactive' }"> {{cat.status}}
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
                                    @click="setCurrent(cat); $bvModal.show('edit-category') "
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Edit</span>
                                  </button>
                                </div>                         
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="cat.status == 'inactive'"
                                    @click="changeCatStatus(cat,'active')"
                                  >
                                    <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                    <span>Activate</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    v-if="cat.status == 'active'"
                                    @click="changeCatStatus(cat,'inactive')"
                                  >
                                    <i class="pe-7s-switch icon-gradient bg-love-kiss mr-2"></i>
                                    <span>Deactivate</span>
                                  </button>
                                </div>
                                <div>
                                  <button
                                    type="button"
                                    tabindex="0"
                                    class="dropdown-item"
                                    @click="setCurrent(cat); deleteCat(cat);"
                                  >
                                    <i class="pe-7s-trash icon-gradient bg-danger mr-2"></i>
                                    <span>Delete</span>
                                  </button>
                                </div>
                              </b-dropdown>
                            </div>
                      </td>                 
                    </tr>                
                  </tbody>
                </table>
              <!-- </div> -->
          </div>      
        </div>
        <div class="d-block text-right card-footer">
          <!-- <pagination :links="paymentNames.links" v-on:fetchDataFrom="getNextPage($event)"></pagination> -->
        </div>
      </div>
      <!-- Add category modal  -->
        <b-modal id="add-category" hide-footer title="Add category">
          <addcategory :my_modal="this.$bvModal" @cat-created="QuizCategories"/>
        </b-modal>
        <!-- edit category modal  -->
        <b-modal id="edit-category" hide-footer title="Edit category">
          <editcategory :my_modal="this.$bvModal" :category="category" @cat-edited="QuizCategories"/>
        </b-modal>
     
        
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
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
import editcategory from "./EditCategory";
import addcategory from "./AddCategory";


library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);

export default {
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon, 
        editcategory, 
        addcategory,
    },
    data(){
        return {
            loading: false,
            categories:[],
            category:{},
        }
    },
    methods: {
      //get quiz categories
      QuizCategories(){
        this.loading = true;
        let url = this.$route("quiz.admin.settings.get.category")
        axios
        .get(url)
        .then((res) => {
          this.categories = res.data;
          this.loading = false;
        })
        .catch((err) => {
          swal("Error", "unable to get categories", "error");
          this.loading = false;
        })
      },

      //change category status
      changeCatStatus(cat,status){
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
              "/quiz/admin/category/manage_status?id=" +
                cat.id +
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

       //Delete Category
      deleteCat(cat,status){
        this.$swal({
        icon: "warning",
        title: "Delete Category",
        text: "Are you sure you want to perform this operation?",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
      }).then((result) => {
        if (result.value) {
          axios
            .get("/quiz/admin/category/delete?id="+cat.id)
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
            .catch((err) => {
              this.$swal("Error", err.response.data.message, "error");
              this.loading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.loading = false;
        }
      });
      },
      syncStyle(){
        this.loading = true;
        axios
        .get(this.$route("quiz.admin.settings.seed.settings"))
        .then(() =>{
          axios
          .get(this.$route("quiz.admin.settings.seed.ratings"))
          this.QuizCategories();
          this.loading = false;
 
        })
 
      },
      setCurrent(cat){
        this.category = cat;
      },
    },
    mounted(){
      this.QuizCategories();
    },
}
</script>

<style scoped>

</style>