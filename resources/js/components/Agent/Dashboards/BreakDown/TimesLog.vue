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
                            <th>Time(s) Logged In</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- {{data}} -->
                        <tr>
                            <td>1</td>
                            <td>{{data.lname}} {{data.fname}} {{data.mname}}</td>
                            <td>
                                <span v-for="(dt, index) in data.logged_time" :key="index">
                                    {{dt | moment("h:mm:ss a")}} <br/>
                                    <!-- {{data.is_logged_in | moment("dddd, MMMM Do YYYY, h:mm:ss a")}} -->
                                </span>
                            </td>
                            
                        </tr>
                    </tbody>
                </table>
           </div>
       </div>
     </div>
  </div>
</template>

<script>
import Vue from "vue";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {
  props: {
    tenantId:String,
    userType:String,
    my_modal: Object,
    data : {},
  },
  components: {
    VueElementLoading,
  },
  data: () => ({
    loading: false,
    form: {
        userType: "",
        tenantId: "",
    },
    users:{}
  }),

  methods: {

    closeMe() {
      this.my_modal.hide("times-log");
    },
  },

  mounted: function () {
  
  },
};
</script>

<style scoped>
</style>
