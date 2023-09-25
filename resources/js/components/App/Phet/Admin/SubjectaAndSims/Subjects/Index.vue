<template>
  <div>
    <div class="col-sm-12 mt-2">
      <!-- <stats :statistics="stats" :key="componentKey" /> -->
    </div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Manage  Subjects
        </div>

        <div v-if="agentHasPermission('add_session')" class="btn-actions-pane-right text-capitalize actions-icon-btn">
          <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
            <span slot="button-content">
              <font-awesome-icon icon="th" />
            </span>
            <div>
              <button
                type="button"
                tabindex="0"
                class="dropdown-item"
                @click="$bvModal.show('create-phet-subject')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Subject</span>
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
                <input type="text" @keyup.enter="getAllphetSubjects(filter)" v-model="filter.search" class="form-control" placeholder="Name of Subject"/>
              </div>
            </div>
          </div>
          <div class="scroll-area-lg">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <table
              v-if="phetSubjects.data.length"
              class="table table-sm table-striped table-bordered table-hover table-responsive-sm"
            >
              <thead>
                <tr>
                  <th width="10%">#</th>
                  <th width="10%">Subject Name</th>
                  <th width="15%">Status</th>
                  <th width="5%">Action</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(s,i) in phetSubjects.data" :key="i" >
                  <td>{{i + 1}} <span class="icon_span display" :id="`rowEmoji${i+1}`">👉</span></td>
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
                            @click="passDataToComponent(s, i+1)"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Manage  Topics</span>
                          </button>
                        </div>
                        <div v-if="agentHasPermission('add_session')"> 
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="$bvModal.show('edit-phet-subject'); setCurrent(s)"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Edit Subject</span>
                          </button>
                        </div>
                        <div v-if="agentHasPermission('add_session')">
                          <button
                            type="button"
                            tabindex="0"
                            class="dropdown-item"
                            @click="deletePhetSubject(s)"
                          >
                            <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                            <span>Delete Subject</span>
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
      </div>
      <div class="text-right card-footer">
        <pagination :links="phetSubjects.links" v-on:fetchDataFrom="getNextPage($event)"></pagination>
      </div>
    </div>

    <!-- Create Single Entry Modal  -->
    <b-modal id="create-phet-subject" hide-footer title="Add New Subject">
      <create-phet-subject @subject-created="getAllphetSubjects" :my_modal="$bvModal" />
    </b-modal>
    <b-modal id="edit-phet-subject" hide-footer title="Edit Subject">
      <edit-phet-subject @subject-edited="getAllphetSubjects" :data="currentSubject" :my_modal="$bvModal" />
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
import CreatePhetSubject from "@/components/App/Phet/Admin/SubjectaAndSims/Subjects/Partials/create-phet-subject";
import EditPhetSubject from "@/components/App/Phet/Admin/SubjectaAndSims/Subjects/Partials/edit-phet-subject";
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
    "create-phet-subject": CreatePhetSubject,
    "edit-phet-subject": EditPhetSubject,
    stats: Statistics,
    ImageUpload,
  },
  metaInfo() {
    return {
      title: "EDUTAMS - phetSubjects Management",
    };
  },
  layout: (h, page) => h(Main, [page]),
  mounted() {
    this.getAllphetSubjects()
  },
  data() {
    return {
      loading: false,
      picLoading: false,
      search: "",
      states: {},
      filter: {},
      phetSubjects: { data: [] },
      currentSubject: {},
      stats: [
        { heading: "Total", user_type: "phetSubjects", value: 0 },
        { heading: "Male", user_type: "phetSubjects", value: 0 },
        { heading: "Female", user_type: "phetSubjects", value: 0 },
        { heading: "Female", user_type: "phetSubjects", value: 0 },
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
      currentPg:false,
      selectedStatus:false
    };
  },
  methods: {
    passDataToComponent(d,i){
      document.querySelectorAll(`.icon_span`).forEach(item => {
        item.classList.add('display')
      });
      document.querySelector(`#rowEmoji${i}`).classList.remove('display')
      this.selectedStatus = true;
      this.selectedIndex = i;
      console.log(this.selectedIndex);
      bus.$emit('data', d)
    },
    searchData() {
      this.filter.search = this.search;
      this.getAllphetSubjects(this.filter);
    },
    getAllphetSubjects(filters = null, url = false) {
      this.loading = true;
      let uri = url ? url : this.$route("agent.phet.admin.subjects.all");
      axios
        .post(uri, { filters: filters })
        .then((res) => {
          this.phetSubjects = res.data;

          this.toggleIcon(true)
         
        })
        .catch((err) => {
          swal("Error", this.getMessage("fetchError", ["Student"]), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    toggleIcon() {
        if(this.selectedStatus)  {
          this.selectedIndex += 1;
          document.querySelectorAll(`.icon_span`).forEach(item => {
            item.classList.add('display')
          });
            
          setTimeout(() => {
            document.querySelector(`#rowEmoji${this.selectedIndex}`).classList.remove('display')
          }, 1000);
        }
    },
    // method to get the next page of items
    getNextPage(k) {
      this.getAllphetSubjects(this.filter, k);
      this.currentPg = k
    },
    closeMe(param) {
      this.$bvModal.hide(param);
    },

    setCurrent(d) {
      this.currentSubject=d;
    },
    deletePhetSubject(rec) {
      this.loading=true;
      this.$swal({
        icon: "warning",
        title: "Delete Phet Subject",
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
          axios.post(this.$route("agent.phet.admin.subjects.delete"), {id:rec.id})
            .then(({ data }) => {
                this.loading = false;
                document.querySelectorAll(`.icon_span`).forEach(item => {
                item.classList.add('display')
              });
                toastr["success"]("Phet subject deleted successfully", "success"); 
                this.getAllphetSubjects();

            })
            .catch((err) => {
                this.loading = false;
                if(err.response.status ==405) {
                   return this.$swal("Error", "You need to remove allocated topics under this subject to continue your deletion.", "error");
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
.display {
  transition: ease-in-out .3s !important;
  display: none;
}
</style>