<template>
  <div>
    <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>

    <nav aria-label="breadcrumb">
       <ol class="breadcrumb">
            <li class="breadcrumb-item"><inertia-link :href="$route('home')">Dashboard</inertia-link></li>
            <li class="breadcrumb-item"><inertia-link :href="$route('hostel')">Hostel</inertia-link></li>
            <li class="breadcrumb-item active" aria-current="page">Overview</li> 
        </ol>
    </nav> 

     <div class="main-card mb-4 card shadow-none">
        <VueElementLoading
        :active="Loading"
        spinner="line-scale"
        color="var(--primary)"
        />    
        
        <div class="card-header">
        <i class="header-icon pe-7s-tools icon-gradient bg-plum-plate"></i>Hostel Overview &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
        <b-popover :target="'classManager'"
                    :placement="'right'"
                    title="Grade Settings"
                    triggers="hover focus"
                    :content="'Set the score range with the appropriate grade and remarks.Kindly note that whatever is set here is what will appear on the students result.'">
        </b-popover>         
        </div>

        <div class="card-body"> 

            <div class="col-sm-12 mt-2">
              <stats :statistics="stats" :key="componentKey" />
            </div> 

            <div class="row">        
                <div class="col-md-12">
                 
                 <div class="row">
                    <div class="col-md-4 mb-4">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Select Session/Term</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.sesTermId">
                            <option value="">-- Select Session/Term -- </option>
                            <option v-for="ses_term in sesterm" :key="ses_term.id"
                                    :value="ses_term.id">{{ses_term.session.sesname + ' - ' + ses_term.term.term_name}}
                            </option>
                        </select>
                        </div>
                    </div> 

                                        
                    <div class="col-md-4 mb-4">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Room Category</span>
                        </div>
                        <select class="form-control custom-select">
                            <option value="">-- Select Room Category -- </option>
                            <option>Regular</option>
                        </select>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Building</span>
                        </div>
                        <select class="form-control custom-select">
                            <option value="">-- Select Building -- </option>
                            <option>Regular</option>
                        </select>
                        </div>
                    </div>
                
                 </div>



                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                    <tr>
                        <th width="5%">#</th>
                        <th width="30%">Fullname</th>
                        <th width="15%">Gender</th>
                        <th width="10%">Class</th>
                        <th width="15%">Room</th>
                        <th width="20%">Category</th>
                    </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Olawale Johnson</td> 
                            <td>Male</td>
                            <td>JSS1</td>
                            <td>Room 1</td>
                            <td>Regular</td>
                        </tr> 
                        <tr>
                            <td>2</td>
                            <td>Adewale Akeem</td> 
                            <td>Male</td>
                            <td>JSS3</td>
                            <td>Room 9</td>
                            <td>Executive</td>
                        </tr>                              
                    </tbody>
                </table>
            </div>
            </div>
        
        </div>


        <!-- Create Session/Term Modal  -->
        <!-- <b-modal :id="'set-grade'" hide-footer>
            <template v-slot:modal-title>
            Set Grade
            <b-badge href="#" variant="info" id="sessTermCreate" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
            </template>
            <b-popover
            :target="'sessTermCreate'"
            :placement="'right'"
            title="Set New Grade"
            triggers="hover focus"
            :content="'Here allow admin to add new grade to the existing one of their preference then click on save button.'"
            ></b-popover>
            <set-grade
            :my_modal="this.$bvModal" @gradeCreated="getSettings"
            />
        </b-modal> -->

        <!-- Edit Building Modal  -->
        <!-- <b-modal :id="'edit-grade'" hide-footer>
            <template v-slot:modal-title>
            Edit Grade
            <b-badge href="#" variant="info" id="editGradeInfo" pill>
                <i class="fa fa-question" aria-hidden="true"></i>
            </b-badge>
            </template>
            <b-popover
            :target="'editGradeInfo'"
            :placement="'right'"
            title="Edit Grade"
            triggers="hover focus"
            :content="'Here allow you to edit your grade to your own preference by filling the dialog box appropriately then click on save button.'"
            ></b-popover>
            <EditGrade
            :my_modal="this.$bvModal" @gradeUpdated="getSettings" :grade="currentGrade"
            />
        </b-modal> -->
    </div>
  </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import { library } from "@fortawesome/fontawesome-svg-core";
import Statistics from "./Statistics.vue";
// import EditGrade from "./EditGrade";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
   components: {
    "font-awesome-icon": FontAwesomeIcon,
    PageTitle,
    "stats" : Statistics,
    VueElementLoading,
    // EditGrade,
    // "set-resumption" :SetResumption
  },
  layout: (h, page) => h(Main, [page]),
  data() {
    return {
      heading: "Hostel Overview",
      subheading:
      "A record of the hostel activities",
      icon: "vsm-icon pe-7s-graph1",
      Loading: false,
      sesterm: {},
      currentGrade: {},
      filter: {
          sesTermId: '',
      },
     stats: [
        { heading: "Total", user_type: "Bedspaces", value: 0 },
        { heading: "Total", user_type: "Bedspace Occupied", value: 0 },
        { heading: "Total", user_type: "Bedspace Unoccupied", value: 0 }
      ],
     componentKey: 0,
    };
  },
  methods: {
      setCurrent(data){
          this.currentGrade = data;
      },
    getAllSessionTerm(){
        this.Loading = true;
        axios
        .get("/sessionterm/get/all-ses-term")
        .then((res) => {
          this.sesterm = res.data.sesterm;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.Loading = false;
        });
    },
  },
 beforeCreate(){
      axios
        .get(this.$route('sessionterm.active'))
        .then((res) => {
            // this.st_active = res.data.data.id;
            this.filter.sesTermId = res.data.data.id;
            //this.session_term = res.data.session + ' - ' + res.data.term;
        })
        .catch((err) => {
            swal("Error", "Unable to fetch active session-term", "error");
        })
        .finally(() => {
            // this.loading = false;
        });
  },
  mounted: function () {
      this.getAllSessionTerm();
      // this.getAllSesTerm()
      // this.getAllDivisions()
  },
};
</script>

<style scoped>

</style>