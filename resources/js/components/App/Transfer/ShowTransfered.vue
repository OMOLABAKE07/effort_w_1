<template>
  <div>
    <div class=" mt-4 mb-5 text-center">
        <table class="table table-bordered tabled  mr-3">
            <!-- table-responsive -->
            <thead>
                <tr>
                    <th>Name of student</th>
                    <th>Present class</th>
                    <th>Transferred to</th>
                    <th>Date of Transfer</th>
                    <th>Reason for transfer</th>
                    <th>Transfer Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Dele Alli</td>
                    <td>JSS 3</td>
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
                                @click="studentInfo"
                                >
                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                <span>View Student Details</span>
                                </button>
                            </div>                         
                            <div>
                                <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="studentApproved"
                                >
                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                <span>View Approved Form</span>
                                </button>
                            </div>
                            </b-dropdown>
                        </div> 
                    </td>
                </tr>
                <tr>
                    <td>Dele Alli</td>
                    <td>JSS1</td>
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
                                @click="studentInfo"
                                >
                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                <span>View Student Details</span>
                                </button>
                            </div>                         
                            <div>
                                <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="studentApproved"
                                >
                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                <span>View Approved Form</span>
                                </button>
                            </div>                             
                            </b-dropdown>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>Dele Alli</td>
                    <td>SSS1(Science)</td>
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
                                @click="studentInfo"
                                >
                                <i class="pe-7s-config icon-gradient bg-secondary mr-2"></i>
                                <span>View Student Details</span>
                                </button>
                            </div>                         
                            <div>
                                <button
                                type="button"
                                tabindex="0"
                                class="dropdown-item"
                                @click="studentApproved"
                                >
                                <i class="pe-7s-check icon-gradient bg-success mr-2"></i>
                                <span>View Approved Form</span>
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
</template>

<script>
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
    "font-awesome-icon": FontAwesomeIcon,
},
methods:{
studentInfo(){
    this.$inertia.visit(this.$route("transfer.student.info"))
},
studentApproved(){
    this.$inertia.visit(this.$route("transfer.student.approved.form"))
},
},
}
</script>

<style scoped>

</style>