<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
           Subject Group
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
                @click="$bvModal.show('add-group-subject')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Add Subject Group</span>
              </button>
            </div>
          </b-dropdown>
        </div>
      </div>

      <div class="card-body">
        <div class="row mb-3">
          <div class="col-md-12 mb-3">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Program</span>
              </div>
              <select
                class="custom-select form-control"
                v-model="progid"
                @change="getGroupSubject(progid)"
              >
                <option value>-- Choose --</option>
                <option
                  v-for="program in programs"
                  :key="program.id"
                  :value="program.id"
                >{{program.prog_name}}</option>
              </select>
            </div>
          </div>

        </div>
        <div class="scroll-area-lg" style="overflow-x: scroll;">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <table class="table table-sm table-striped table-bordered table-hover">
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="11%">Group Name</th>
                <th width="60%">Subjects</th>
                <th width="5%">Unit</th>
                <th width="5%">Pass Mark</th>
                <th width="10%">Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(subject, index) in groupSubject" :key="subject.id">
                <td>{{index + 1}}</td>
                <td>{{subject.name}}</td>
                <td>
                  <small v-for="(sub,index) in subject.subjects" :key="index" >
                      <b-badge  variant="secondary">{{sub.subject_name}}</b-badge> &nbsp;
                  </small>
                </td>
                <td>{{subject.unit}}</td>
                <td>{{subject.pass_mark}}</td>
                <td>
                  <div class="mb-2 mr-2 badge badge-pill badge-success">Approved</div>
                </td>
                <td class="text-center">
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
                          @click="$bvModal.show('edit-group-subject'); setCurrent(subject)"
                        >
                          <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                          <span>Edit Subject Group</span>
                        </button>
                      </div>

                      <div>
                        <button
                          type="button"
                          tabindex="0"
                          class="dropdown-item"
                          @click="DeleteGroup(subject);"
                        >
                          <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                          <span>Delete</span>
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
    </div>
    <!-- Create group subjects  here -->
        <b-modal :id="'add-group-subject'" hide-footer  v-if="userHasPermission('setup.academics.class.create')">
            <template v-slot:modal-title>
              Add Subject Group
              <b-badge href="#" variant="info" :id="'create-subschool'" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
            </template>
            <b-popover
              :target="'create-subschool'"
              :placement="'right'"
              title="Add New Class"
              triggers="hover focus"
              :content="'You can add new class name like Creche, KG, pry etc and click on save button to continue.'"
            ></b-popover>
            <AddGroupSubject :my_modal="this.$bvModal" :subschid="sub_school_id" @groupUpdated="getGroupSubject" :programs="programs"
                              :subject="subjects"/>
        </b-modal>

      <!-- edit group subjects  here -->
        <b-modal :id="'edit-group-subject'" hide-footer  v-if="userHasPermission('setup.academics.class.create')">
            <template v-slot:modal-title>
              Edit Subject Group
              <b-badge href="#" variant="info" :id="'create-subschool'" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
              </b-badge>
            </template>
            <b-popover
              :target="'create-subschool'"
              :placement="'right'"
              title="Add New Class"
              triggers="hover focus"
              :content="'You can add new class name like Creche, KG, pry etc and click on save button to continue.'"
            ></b-popover>
            <EditGroupSubject :my_modal="this.$bvModal" :subschid="sub_school_id" @groupEdited="getGroupSubject" :programs="programs"
                              :subject="subjects" :currentGroup="currentGroup"/>
        </b-modal>
  </div>
</template>
<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import VueBootstrapTypeahead from "vue-bootstrap-typeahead";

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
import AddGroupSubject from './add-group-subject.vue';
import EditGroupSubject from './edit-group-subject.vue';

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
  props: {
    sub_school_id : String,
  },
  components: {
    VuePerfectScrollbar,
    "font-awesome-icon": FontAwesomeIcon,
    Spinner,
    VueElementLoading,
    VueBootstrapTypeahead,
    AddGroupSubject,
    EditGroupSubject,
  },

  data() {
    return {
      loading: false,
      search: "",
      programs: {},
      progid: "",
      query: "",
      subjects: [],
      current: [],
      curr:{},
      groupSubject:[],
      currentGroup:{},
    };
  },

  methods: {
    //fuction to get sub school programs
    getProgram() {
      // this.loading = true;
      axios
        .get(this.$route("app.subschool.program.get"))
        .then((res) => {
          this.programs = res.data;
        })
        .catch((err) => {});
    },
    getRegisteredSubject(id) {
      this.searchStatus = false;
      this.current = [];
      if (this.progid != "") {
        this.searchStatus = true;
      }
      this.loading = true;
      axios
        .post(this.$route("app.subschool.subject.getRegSubj"), { id: id })
        .then((res) => {
          this.loading = false;
          this.current = res.data;
        })
        .catch((err) => {
          this.loading = false;
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
    },

    DeleteGroup(data){
      this.loading = true;
        this.$swal({
            icon: "warning",
            title: "Delete Subject Group",
            text: "Are you sure you want to perform this operation?",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
        }).then((result) => {
            if (result.value) {
            axios.get("/academics/subject-group/delete?id="+data.id)
                .then(() => {
                toastr["success"](this.getMessage("SuccessMessage"),"Success");
                this.getGroupSubject()
                })
                .catch((error) => {
                this.$swal("Info", 'Cannot delete subject group.', "info");
                this.loading = false;
                });
            } else {
                this.$swal("Cancelled", "Operation Cancelled", "info");
                this.loading = false;
            }
        });
    },

    setCurrent(data){
      this.currentGroup = data;
    },

    getGroupSubject(progid){
      this.loading = true;
      axios
      .post(this.$route("academics.subject.group.get"), {progid:this.progid})
      .then(res=>{
        this.groupSubject = res.data;
        this.loading = false;
      })
      .catch(err=>{
        this.loading = false;

      })
    },
  },
  mounted: function () {
    this.getProgram();
  },
};
</script>



<style scoped>
#hover:hover {
  background-color: lightgrey;
  cursor: pointer;
}
</style>