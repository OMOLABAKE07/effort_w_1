<template>
  <div>
    <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="header-icon pe-7s-culture icon-gradient bg-primary"></i>Comment Bank   &nbsp; <b-badge href="#" variant="primary" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Result Comment Bank"
              triggers="hover focus"
              :content="'Add and edit result comments here.'">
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
                  @click="$bvModal.show('add-comment')"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Add Comment</span>
                </button>
              </div>
              <!-- <div>
                <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                  @click="loadComment()"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Load Default Comments</span>
                </button>
              </div> -->
            </b-dropdown>
          </div>

        </div>
        <div class="card-body">  
          <div class="row mb-3">
            <div class="col-md-3 col-12 mb-2">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Comment Type</span>
                </div>
                <select class="custom-select form-control" v-model="filters.type" @change="ResComments()">
                    <option value=""> -- Select Type -- </option>
                    <option value="positive"> Positive </option>
                    <option value="negative"> Negative</option>
                </select>
              </div>
            </div>
          </div>

            <div v-if="comments.data == ''"
                class="alert alert-info text-center">
                <b>No Comments in your Bank</b>
            </div>
          <div class="row p-3" v-else>              
              <!-- <div class="col-md-12 table-responsive"> -->
                <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="4%">#</th>
                      <th width="74%">Comment</th> 
                      <th width="15%">Type</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(com, index) in comments.data" :key="index">
                      <td> {{index + 1}} </td>
                      <td> {{com.comment}} </td>
                      <td>
                        <div class="ml-1 badge badge-pill badge-success badge-success" 
                            :class="{ 'badge-success': com.type == 'positive',
                                    'badge-danger': com.type == 'negative' }"> {{com.type}} </div>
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
                                    @click="setCurrent(com); $bvModal.show('edit-comment')"
                                  >
                                    <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                    <span>Edit Comment</span>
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
        <div v-if="comments.data != ''" class="d-block text-right card-footer">
          <pagination :links="comments.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
        </div>
      </div>
      <!-- Add category modal  -->
        <b-modal id="add-comment" hide-footer title="Add Comment">
          <addComment :my_modal="this.$bvModal" @comment-Created="ResComments"/>
        </b-modal>
        <!-- edit category modal  -->
        <b-modal id="edit-comment" hide-footer title="Edit Comment">
          <editComment :my_modal="this.$bvModal" :current_comment="current_comment" @comment-Edited="ResComments" />
        </b-modal>
     
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import toastr from "toastr";
import addComment from "./AddComment"
import editComment from "./EditComment"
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

export default {
    components: {
        VueElementLoading,  
        "font-awesome-icon": FontAwesomeIcon, 
        Pagination,
        addComment,
        editComment,

    },
    data(){
        return {
            loading: false,
            comments:{},
            current_comment:{},
            filters:{
                type:"",
            }
        }
    },
    methods: {
      //get result comment
      ResComments(url = false){
        this.loading = true;
        let uri = url ? url: this.$route("result.get.comment.bank")
        axios
        .post(uri, {filters:this.filters})
        .then((res) => {
          this.comments = res.data;
          this.loading = false;
        })
        .catch((err) => {
          swal("Error", "unable to get Comments", "error");
          this.loading = false;
        })
      },
      //func to load default comments
      loadComment(){

      },
      //set current comment
      setCurrent(comment) {
        this.current_comment = comment;
      },

      getNextPage(k) {
        this.ResComments(k);
        },
    },
    mounted(){
        this.ResComments();
    },
}
</script>

<style scoped>

</style>