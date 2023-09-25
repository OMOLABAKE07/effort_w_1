<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage  Topics
        </div>

        <div 
         v-if="agentHasPermission('add_session')"
         class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button 
              v-if="componentStatus"
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-phet-topics')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Topic</span>
              </button>
              <button 
                v-else
                disabled
                class="btn-block text-center"
                >
                <span>Please select a subject</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-6 mb-2">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Search Filter</span>
              </div>
              <input :disabled="componentStatus == false" type="text" @keyup.enter="searchData" v-model="search" class="form-control" placeholder="Name of Topic"/>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg" v-if="componentStatus">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <table
            v-if="phetTopics.data.length"
            class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
          >
            <thead>
              <tr>
                <th width="10%">#</th>
                <th width="10%">Topic</th>
                <th width="25%">Subject</th>
                <th width="15%">Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(s,i) in phetTopics.data" :key="i">
                <td>{{i + 1}}</td>
                <td>{{s.topic}}</td>
                <td>{{s.subject_name}}</td>
                <td>
                  <span
                    class="badge"
                    :class="{
                      'badge-success' : s.status == 'active',
                      'badge-danger' : s.status == 'inactive',
                    }"
                  >
                  {{s.status}}
                  </span>
                </td>
                <td>
                  <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                    <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                      <span slot="button-content">
                        <font-awesome-icon icon="th" />
                      </span>
                      <div v-if="agentHasPermission('add_session')"> 
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="$bvModal.show('edit-phet-topic'); setCurrent(s)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Edit Topic</span>
                        </button>
                      </div>
                      <div v-if="agentHasPermission('add_session')">
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="deletePhetTopic(s)"
                        >
                          <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                          <span>Delete Topic</span>
                        </button>
                      </div>
                    </b-dropdown>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          <div v-else class="alert alert-info shadow-sm">
            <p>No record found</p>
          </div>
        </div>
        <div v-else>
          <div class="alert alert-info shadow-sm">
            <p>You need to select a subject at the left hand side to view its topic.</p>
          </div>
        </div>
      </div>
      <div class="text-right card-footer">
        <pagination :links="phetTopics.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Create Single Entry Modal  -->
    <b-modal id="create-phet-topics" hide-footer :title="'Add New Topic for ' + data.subject_name ">
      <create-phet-topics @topic-created="getAllphetTopics" :my_modal="$bvModal" :phetSubjects="data" />
    </b-modal>
    <b-modal id="edit-phet-topic" hide-footer title="Edit Topic">
      <edit-phet-topic @topic-edited="getAllphetTopics" :data="currentTopic" :my_modal="$bvModal" :phetSubjects="data" />
    </b-modal>
   
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import Pagination from "@/AgentLayouts/Components/Pagination.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import CreatePhetTopic from "@/components/App/Phet/Admin/SubjectaAndSims/Topic/Partials/create-phet-topic";
import EditPhetTopic from "@/components/App/Phet/Admin/SubjectaAndSims/Topic/Partials/edit-phet-topic";
import Statistics from "@/components/App/UsersManager/Partials/Statistics";
import ImageUpload from "@/components/App/Academic/Schools/ImageUpload";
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
import { bus } from "@/app.js"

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
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    "create-phet-topics": CreatePhetTopic,
    "edit-phet-topic": EditPhetTopic,
    stats: Statistics,
    ImageUpload,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - phetTopics Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
  },
  data() {
    return {
      data:{},
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      phetTopics: { data: [] },
      currentTopic: {},
      stats: [
        { heading: "Total", user_type: "phetTopics", value: 0 },
        { heading: "Male", user_type: "phetTopics", value: 0 },
        { heading: "Female", user_type: "phetTopics", value: 0 },
        { heading: "Female", user_type: "phetTopics", value: 0 },
      ],
      componentKey: 0,
      formTitle: "Change Picture ",
      imgType: "image/x-png,image/gif,image/jpeg",
      image: "",
      form: new Form({
        img: "",
        id: "",
      }),
      duplicates: {},
      phetSubjects: [],
      currentPg:false,
      componentStatus: false,

    };
  },
  created (){
    bus.$on('data', (data) => {
      this.filter.subject_id = data.id
      this.data = data;
      this.getAllphetTopics(this.filter)
      this.componentStatus=true;
    })
  },
  methods: {
    searchData() {
      this.filter.search = this.search;
      this.getAllphetTopics(this.filter);
    },
    getAllphetTopics(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.phet.admin.topics.all");
      axios
        .post(uri, { filters: this.filter })
        .then((res) => {
          this.phetTopics = res.data;
          this.loading = false;

        })
        .catch((err) => {
          this.loading = false;
          swal("Error", this.getMessage("fetchError", ["Topic"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllphetTopics(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },
    getphetSubjects()
    {
      axios
        .post(this.$route("agent.phet.admin.subjects.all"),{activeStatus:true})
        .then((res) => {
          this.phetSubjects = res.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Subjects"]), "error");
        })
        .finally(() => {
        });
    },

    setCurrent(d) {
      this.currentTopic=d;
    },
    deletePhetTopic(rec) {
      this.loading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Phet Topic",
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
          axios.post(this.$route("agent.phet.admin.topics.delete"), {id:rec.id})
            .then(({ data }) => {
                this.loading = false;
                toastr["success"]("Phet Topic deleted successfully", "success"); 

                this.getAllphetTopics();
            })
            .catch((err) => {
                this.loading = false;
                 if(err.response.status ==405) {
                  return this.$swal("Error", "You need to remove allocated videos, links under this topic to continue your deletion.", "error");
                }
                this.$swal("Error", "Operation Failed", "error");
            });
          } else {
            this.$swal("Cancelled", "Operation Cancelled", "info");
            this.loading = false;
          }
      });
    }
  },
  computed: {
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