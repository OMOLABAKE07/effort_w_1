<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
    <div class="content">
      <div class="row">
        <div class="col-sm-12">
          <div class="card-hover-shadow-2x mb-3 card">
            <div class="card-header-tab card-header">
              <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                All Terms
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
                      @click="$bvModal.show('create-term')"
                    >
                      <i class="pe-7s-note icon-gradient bg-grow-early mr-2"></i>
                      <span>Add New Term</span>
                    </button>

                  </div>
                </b-dropdown>
              </div>
            </div>

            <div class="card-body">
              <div class="row mb-3">
                <div class="col-md-3 mb-2">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Name Filter</span>
                    </div>
                    <input type="text" v-model="search"  class="form-control" />
                  </div>
                </div>
              </div>
              <div class="scroll-area-lg">
                <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
                <table class="table table-sm table-striped table-bordered table-hover">
                  <thead>
                    <tr>
                      <th width="5%">#</th>
                      <th width="75%">Term Name</th>
                      <th width="15%">Status</th>
                      <th width="5%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr  v-for="(term, index) in filteredTerms" :key="term.id">
                      <td>
                        {{index+1}}
                      </td>
                      <td>
                        {{term.term_name}}
                      </td>
                      <td>
                        <div
                          class="mb-2 mr-2 badge badge-pill badge-success"
                          :class="{ 'badge-success': term.status == 'active',
                          'badge-danger': term.status == 'inactive' }"
                        >
                          {{term.status}}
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
                                @click="setCurrentTerm(term); $bvModal.show('edit-term')"
                              >
                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                <span>Edit Term</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="term.status == 'inactive'"
                                @click="changeTermStatus(term, 'active')"
                              >
                                <i class="pe-7s-switch icon-gradient bg-strong-bliss mr-2"></i>
                                <span>Activate Term</span>
                              </button>

                              <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                v-if="term.status == 'active'"
                                @click="changeTermStatus(term, 'inactive')"
                              >
                                <i class="pe-7s-close-circle icon-gradient bg-strong-bliss mr-2"></i>
                                <span>Deactivate Term</span>
                              </button>
                            </div>
                          </b-dropdown>
                        </div>
                      </td>
                    </tr>
                  </tbody>
                </table>

              </div>
            </div>
            <div class="d-block text-right card-footer">
              <pagination :links="terms.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
            </div>
          </div>
        </div>
      </div>
    </div>

   <!-- Modal to add new session  -->
    <b-modal id="create-term" hide-footer title="Add Term">
      <create-term :my_modal="this.$bvModal"/>
    </b-modal>

    <!-- Modal to edit session details -->
    <b-modal id="edit-term" hide-footer title="Edit Term Details">
      <edit-term :my_modal="this.$bvModal" :current_term="current_term"/>
    </b-modal>
  </div>
</template>


<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import create from '@/components/Agent/Term/create.vue';
import edit from '@/components/Agent/Term/edit.vue'

import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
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
  faQrcode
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
    PageTitle,
    VuePerfectScrollbar,
    Pagination,
    "create-term": create,
    "edit-term": edit,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading
  },
  metaInfo() {
    return {
      title: "EDUTAMS - Terms Management"
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllTerms()
  },
  data: function() {
    return {
      loading: false,
      MPloading: false,
      heading: "Terms",
      subheading: "This where to manage all Terms",
      icon: "pe-7s-safe icon-gradient bg-tempting-azure",
      current_term: null,
      terms: {data:[]},
      search:''
    };
  },
  methods: {
    // method to get all sessions
    getAllTerms(filters = null, url = false) {
    this.loading = true;
    let uri = url ? url : this.$route("agent.terms");
    axios
      .post(uri, { filters: filters })
      .then(res => {
        this.terms = res.data;
      })
      .catch(err => {
        swal("Error", this.getMessage("fetchTermError"), "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllTerms(this.filter, k);
    },

    // Method to change session status
    changeTermStatus(term, status) {
        this.loading = true;
       this.$swal({
          icon:'warning',
          title: 'Change Term Status',
          text: 'Are you sure you want to perform this operation?',
          type: 'warning',
          showCancelButton: true,
          confirmButtonText: 'Yes Continue!',
          cancelButtonText: 'No, Exit!',
          cancelButtonColor: '#d92550',
          showCloseButton: true,
          showLoaderOnConfirm: true
        }).then((result) => {
          if(result.value) {
            axios
                .get("/agent/term/manage_status?id=" + term.id + "&status=" + status)
                .then(()=>{
                    this.$swal('Success', 'Operation Successful', 'success')
                    this.$inertia.reload({
                    method: "get",
                    data: {},
                    preserveState: false,
                    preserveScroll: false,
                    only: []
                    });
                })
                .catch(error => {
                this.$swal("Error", error, "error");
                this.loading = false;
                this.errored = true;
                })
          } else {
                this.$swal('Cancelled', 'Operation Cancelled', 'info');
                this.loading = false;
          }
        });
    },
    setCurrentTerm(term){
      this.current_term = term;
    }
  },
  computed:{
    filteredTerms:function(){
      return this.terms.data.filter((term)=>{
        return  term.term_name.toLowerCase().match(this.search.toLowerCase());
      });
    }
  }

}
</script>

<style scoped>
</style>
