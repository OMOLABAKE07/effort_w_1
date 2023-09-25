<template>
  <div>
    <!-- pay list -->
    <div class="main-card mb-3 card shadow">
        <div class="card-body">
            <div class=" card p-4">
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session Term</span>
                            </div>
                            <select class="form-control custom-select">
                                <option value="">-- Select Session Term --</option>
                                <option value="">2020/2021 First Term</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Payhead</span>
                            </div>
                            <select class="form-control custom-select">
                                <option value="">-- Select Pay Head --</option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Status</span>
                            </div>
                            <select class="form-control custom-select">
                                <option value="">-- Select Status --</option>
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12  col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Student</span>
                            </div>
                            <input type="text" class="form-control">
                        </div>
                    </div>
                </div>
            </div><br>
        </div>
        <div class="col-12">
            <div class="card-hover-shadow-2x mb-3 card">
                <div class="card-body">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th>#</th>
                            <th>User ID</th>
                            <th>Full Name</th>
                            <th>Session</th>
                            <th>Class</th>
                            <th>Pay Head</th>
                            <th>Order_id</th>
                            <th>Transaction Date</th>
                            <th>Status</th>
                            <th width="5%">Action </th>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>34435fd</td>
                                <td>demi adetayo</td>
                                <td>2020/2021</td> 
                                <td>Jss1</td> 
                                <td>School Fees</td>
                                <td>232werw3244</td>
                                <td>12/3/2020</td> 
                                <td>
                                    <div class="ml-1 badge badge-pill badge-success badge-success">Approved</div>
                                </td>
                                <td>
                                    <div class="btn-actions-pane-right text-capitalize actions-icon-btn">
                                        <b-dropdown toggle-class="btn-icon btn-icon-only" variant="link" right>
                                            <span slot="button-content">
                                            <font-awesome-icon icon="th" />
                                            </span>
                                            <button
                                                type="button"
                                                tabindex="0"
                                                class="dropdown-item"
                                            >
                                                <i class="pe-7s-note icon-gradient bg-happy-itmeo mr-2"></i>
                                                <span>Edit Payment</span>
                                            </button>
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
    components:{
        "font-awesome-icon": FontAwesomeIcon,
    }

}
</script>

<style scoped>

</style>