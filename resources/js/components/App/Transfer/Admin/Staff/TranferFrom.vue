<template>
    <div>
        <page-title :heading="heading" :subheading="subheading" :icon="icon"></page-title>
        <div class="main-card mb-4 mt-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
          <i class="header-icon pe-7s-repeat icon-gradient bg-plum-plate"></i>Staff Transfers   &nbsp; <b-badge href="#" variant="info" id="classManager" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
          <b-popover :target="'classManager'"
              :placement="'right'"
              title="Quiz Category"
              triggers="hover focus"
              :content="'Here, you to add various kind of payment name of your school preference and also to edit it. e.g school fee, Application fee, Uniform fee, Beret fee etc.'">
          </b-popover>

          <!-- <div class="btn-actions-pane-right text-capitalize actions-icon-btn" >
            <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
              <span slot="button-content">
                <font-awesome-icon icon="th" />
              </span>
              <div>
                <button
                  type="button"
                  tabindex="0"
                  class="dropdown-item"
                  @click="transferInstruction"
                >
                  <i class="pe-7s-plus icon-gradient bg-grow-early mr-2"></i>
                  <span>Initiate Transfer</span>
                </button>
              </div>
            </b-dropdown>
          </div> -->

        </div>
        <div class="card-body">
            <div class=" pt-2 jumbotron-fluid">
                <div class="card mb-4">
                    <div class="card-body">
                        <form action="" class="mt-3">
                            <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">Session Term</span>
                                </div>
                                    <select class="form-control custom-select" id="sel1">
                                    <option class="text-dark text-center">-- Select Session Term --</option>
                                    <option>2020/2021</option>
                                    <option>2021/2022</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">Programme</span>
                                </div>
                                <select class="form-control text-center custom-select" id="sel1">
                                    <option class="text-dark text-center">-- Select Programme --</option>
                                    <option>Creche</option>
                                    <option>Kindergathen</option>
                                    <option>Nursery</option>
                                    <option>Primary</option>
                                    <option>Junior Secondary</option>
                                    <option>Senior Secondary(Science)</option>
                                    <option>Senior Secondary(Business)</option>
                                    <option>Senior Secondary(Humanities)</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">Class</span>
                                </div>
                            <select class="form-control custom-select" id="sel1">
                                    <option class="text-dark text-center">-- Select Class --</option>
                                    <option>JSS1</option>
                                    <option>JSS 2</option>
                                    <option>JSS 3</option>
                                    <option>SSS 1</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light">Status</span>
                                </div>
                                <select class="form-control custom-select" id="sel1">
                                    <option class="text-dark text-center">-- Select Status --</option>
                                    <option>Pending</option>
                                    <option>Approved</option>
                                    <option>Declined</option>
                                </select>
                                </div>
                            </div>
                            <div class="col-md-4 mt-3">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light">Search</span>
                                    </div>
                                    <input type="text" class="form-control" placeholder="">
                                </div>
                            </div>
                        </div>
                        </form>    
                    </div>
                </div>
                <div class="card ">
                    <div class="card-body">
                        <div class=" mt-4 mb-5 text-center">
                            <!-- table-responsive -->
                        <table class="table table-bordered tabled mr-3">
                            <thead>
                                <tr>
                                    <th>S/N</th>
                                    <th>Name of Staff</th>
                                    <!-- <th>Present class</th> -->
                                    <th>Transferred From</th>
                                    <th>Date of Transfer</th>
                                    <th>Reason for transfer</th>
                                    <th>Transfer Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td width="5">1</td>
                                    <td>Dele Alli</td>
                                    <!-- <td>JSS 3</td> -->
                                    <td>Hopewell Model Academy</td>
                                    <td>26/04/2020</td>
                                    <td>Change of environment</td>
                                    <td><span class="badge badge-pill badge-warning">Pending</span></td>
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
                                                @click="StaffInfo"
                                                >
                                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                                <span>View transfer information</span>
                                                </button>
                                            </div>                         
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                                <span>Approve</span>
                                                </button>
                                            </div>
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-close-circle icon-gradient bg-danger mr-2"></i>
                                                <span>Decline</span>
                                                </button>
                                            </div>                             
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Chukweze Samuel</td>
                                    <!-- <td>JSS1</td> -->
                                    <td>Divine Int'l School</td>
                                    <td>22/03/2020</td>
                                    <td>Needs a new challenge</td>
                                    <td><span class="badge badge-pill badge-success">Approved</span></td>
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
                                                >
                                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                                <span>View transfer information</span>
                                                </button>
                                            </div>                         
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                                <span>Approve</span>
                                                </button>
                                            </div>
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-close-circle icon-gradient bg-danger mr-2"></i>
                                                <span>Decline</span>
                                                </button>
                                            </div>                             
                                            </b-dropdown>
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Leon Balogun</td>
                                    <!-- <td>SSS1(Science)</td> -->
                                    <td>Ceasar group of Schools</td>
                                    <td>24/12/2020</td>
                                    <td>School fees cost too high</td>
                                    <td><span class="badge badge-pill badge-danger">Declined</span></td>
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
                                                @click="StaffInfo"
                                                >
                                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                                <span>View transfer information</span>
                                                </button>
                                            </div>                         
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                                <span>Approve</span>
                                                </button>
                                            </div>
                                            <div>
                                                <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                                >
                                                <i class="pe-7s-close-circle icon-gradient bg-danger mr-2"></i>
                                                <span>Decline</span>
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
            </div>
        </div>
      </div>
    </div>
</template>

<script>
import Main from "@/AppLayouts/Wrappers/baseLayout";
import PageTitle from "@/AppLayouts/Components/PageTitle";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import Trend from "vuetrend";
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
    PageTitle,
    VuePerfectScrollbar,
    VueElementLoading,
    Slick,
    "font-awesome-icon": FontAwesomeIcon,
    trend: Trend,
    Spinner,
},

layout: (h, page) => h(Main, [page]),
metaInfo() {
    return {
      title: "EDUTAMS - Staff Transfer"
    };
  },
data () {
return {
    heading: "Staff Transfer",
    subheading:"Manage Staff Transfers",
    icon: "header-icon pe-7s-repeat icon-gradient bg-plum-plate",   
    loading:false,
}},
methods:{
StaffInfo(){
    this.$inertia.visit(this.$route("transfer.staff.info"))
},
transferInstruction(){
    this.$inertia.visit(this.$route("transfer.staff.instruction"))
}
},

mounted(){
    
},

}
</script>

<style scoped>

</style>