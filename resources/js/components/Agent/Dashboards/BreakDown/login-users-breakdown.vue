<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
     <div class="row">
       <div class="col-md-12 scroll-area-lg">
           <div class="table-responsive-sm">
                <table class="table table-sm table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User Details</th>
                            <th>Date/Time Logged In</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(u,index) in users" :key="index">
                            <td>{{index+1}}</td>
                            <td>{{u.lname}} {{u.fname}} {{u.mname}}</td>
                            <td>{{u.is_logged_in | moment("dddd, MMMM Do YYYY, h:mm:ss a")}}</td>
                            <td>
                               <div
                                  class="btn-actions-pane-right text-capitalize actions-icon-btn"
                                >
                                  <b-dropdown
                                    toggle-class="btn-icon btn-icon-only"
                                    variant="link"
                                    right
                                  >
                                    <span slot="button-content">
                                      <font-awesome-icon icon="th" />
                                    </span>
                                    <div>
                                      <button
                                        type="button"
                                        tabindex="0"
                                        class="dropdown-item"
                                        @click="setCurrent(u); $bvModal.show('times-log');"
                                      >
                                      More Details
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
      <!-- View users list modal  -->
    <b-modal id="times-log" 
    size="md" hide-footer 
    :title="'Logged in '+countTimes+' times '" >
      <times-log :my_modal="this.$bvModal" :data="data" />
    </b-modal> 
  </div>
 
    <!--  + (from != null || from != undefined)?' From '+from+' to '+to :'Today' -->
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
import { library } from "@fortawesome/fontawesome-svg-core";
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

import TimesLog from "./TimesLog.vue";

export default {
  props: {
    tenantId:String,
    userType:String,
    from:String,
    to:String,
    my_modal: Object,
  },
  components: {
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
    'times-log' : TimesLog, 
  },
  data: () => ({
    loading: false,
    form: {
        userType: "",
        tenantId: ""
    },
    data : {},
    users:{},
    countTimes : 0
  }),

  methods: {

    closeMe() {
      this.my_modal.hide("users-list");
    },

    getUsers() {
     this.form.userType = this.userType
     this.form.tenantId = this.tenantId
     this.form.from = this.from
     this.form.to = this.to
       this.loading=true
       
      axios
        .post("/agent/get_logged_in_users_by_user_type", this.form)
        .then((res) => {
          
          let arr = Object.entries(res.data);

          this.users = arr[0][1]
        })
        .catch((err) => {
          swal("Error", "Unable to fetch record");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    
    setCurrent(data){
      this.data = data
      this.countTimes = data.logged_time.length;
    }
  },

  mounted: function () {
      this.getUsers()
      // this.getUsersByDay()
  },
};
</script>

<style scoped>
</style>
