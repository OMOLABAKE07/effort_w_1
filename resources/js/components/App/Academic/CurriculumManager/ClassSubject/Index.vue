<template>
  <div>
    <div class="card-hover-shadow-2x mb-3 card">
      <div class="card-header-tab card-header">
        <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
          <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
          Class Subject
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
                @click="$bvModal.show('create-single-parent')"
              >
                <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                <span>Print Curriculum</span>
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
                @change="getRegisteredSubject(progid)"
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

          <div class="col-md-12 mb-3 p-4 table-info w-100" v-if="searchStatus">
            <input
              autocomplete="off"
              type="text"
              v-model="query"
              @keyup="searchSubject"
              @keyup.enter="searchedSubject"
              class="form-control input-circle-right"
              placeholder="Search For Subjects here!!!"
            />
            <div
              class="panel-footer bg-light "
              v-if="subjects.length"
              style="position:absolute; z-index:1000;"
            >
              <ul class="list-group">
                <li
                  class="list-group-item"
                  id="hover"
                  v-for="subject in subjects"
                  :key="subject.id"
                  @click="getCurrent(subject)"
                >{{subject.subject_code}} - {{subject.subject_name}}</li>
              </ul>
            </div>
          </div>
        </div>
        <div class="scroll-area-lg" style="overflow-x: scroll;">
          <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
          <table class="table table-sm table-striped table-bordered table-hover">
            <thead>
              <tr>
                <th width="5%">#</th>
                <th width="7%">Subject Code</th>
                <th width="64%">Subject</th>
                <th width="5%">Unit</th>
                <th width="5%">Pass Mark</th>
                <th width="10%">Status</th>
                <th width="5%">Action</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(subject, index) in current" :key="index">
                <td>{{index + 1}}</td>
                <td>{{subject.subject_code}}</td>
                <td>{{subject.subject_name}}</td>
                <td><input type="number" class="form-control" v-model="subject.unit"> </td>
                <td><input type="number" class="form-control" v-model="subject.pass_mark"> </td>
                <td>
                  <div class="mb-2 mr-2 badge badge-pill badge-success">Approved</div>
                </td>
                <td class="text-center">
                  <i
                    class="text-danger fa fa-trash fa-1x"
                    @click=" removeRec(index)"
                    style="cursor:pointer;"
                  ></i>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
          
      </div>
      <div class="card-footer text-right float-right">
        <b-row>
            <b-col lg="12">
              <button
                type="button"
                tabindex="0"
                class="btn btn-primary btn-sm "
                @click="saveSubject()"
                v-if="searchStatus"
              >
                <span>Save All</span>
              </button>
            </b-col>
          </b-row>
      </div>
    </div>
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
  },

  data() {
    return {
      loading: false,
      search: "",
      programs: {},
      classes: {},
      progid: "",
      query: "",
      subjects: [],
      searchStatus: false,
      current: [],
      subj_unit:2,
      curr:{},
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

    saveSubject() {
      this.loading = true;
      let uri = this.$route("app.subschool.subject.savesubject");
      axios
        .post(uri, { qry: this.current, progid: this.progid })
        .then((res) => {
          this.subjects = res.data;
          this.loading = false;
          toastr["success"](this.getMessage("SuccessMessage"), "Success");
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },
    searchSubject() {
      this.loading = true;

      if (this.query != "") {
        let uri = this.$route("app.subschool.subject.searchsubject");
        axios
          .post(uri, { qry: this.query })
          .then((res) => {
            this.subjects = res.data;
            this.loading = false;
          })
          .catch((err) => {
            toastr["error"]("record not found", "Error");
          });
      }
      this.loading = false;
      this.subjects = [];
    },

    getCurrent(rec) {
      
      if(this.current.some((v) => v.id == rec.id)) {
        return toastr["error"]("Duplicate entry detected for subject " + rec.subject_name, "Error");

      } 
      // this.rec.forEach(cur=>{
            // Object.assign(rec, {unit:2})
          // });
      this.current.push(rec);
      
      this.subjects = [];
      this.query = "";
    },

    searchedSubject() {
      this.loading = true;
      let uri = this.$route("app.subschool.subject.searchedsubject");
      axios
        .post(uri, { qry: this.query })
        .then((res) => {
          if (res.data[0]) {
            // Object.assign(res.data[0], {unit:2})
            this.current.push(res.data[0]);
          }
          this.query = "";
          this.subjects = [];
          this.loading = false;
        })
        .catch((err) => {
          toastr["error"]("record not found", "Error");
        });
    },

    removeRec(id) {
      this.current.splice(id, 1);
    },
    //fuction to get sub school classes
    getClasses() {
      axios
        .get(this.$route("app.subschool.class.get"))
        .then((res) => {
          this.classes = res.data;
        })
        .catch((err) => {
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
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
          // this.curr.forEach((cur, i)=>{
           
          //   Object.assign(cur, {unit:2})
          //   console.log(i);
          // });
          // this.current= this.curr;
            // Vue.set(this.current, i, this.curr)
        })
        .catch((err) => {
          this.loading = false;
          //   swal("Error", "unable to get data", "error");
          // console.log("error");
        });
    },
    typeAhead() {
      var chiefComplaints = new Bloodhound({
        datumTokenizer: function (resp) {
          return Bloodhound.tokenizers.whitespace(resp.value);
        },
        queryTokenizer: Bloodhound.tokenizers.whitespace,
        remote: {
          wildcard: "%QUERY",
          url: this.$route("app.subschool.subject.get"),
          transform: function (response) {
            return $.map(response, function (restaurant) {
              return { value: restaurant.name };
            });
          },
        },
      });

      $("input#chiefComplaintInput").typeahead(
        {
          hint: false,
          highlight: true,
          minLength: 2,
          limit: 10,
        },
        {
          name: "chiefComplaints",
          display: "value",
          source: chiefComplaints,
          templates: {
            header: '<h4 class="dropdown">Restaurants</h4>',
          },
        }
      );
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