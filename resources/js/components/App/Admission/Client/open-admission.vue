<template>
  <div>
    <b-row>
        <b-col
            lg="12"
            md="12"
            sm="12"
            class="h-100 d-flex bg-primary justify-content-center align-items-center"
            :class="colorScheme.sidecolor"
          >
          <b-col lg="9" md="10" sm="12" class="mx-auto app-login-box">
            <div class="text-center">
              <img :src = "tenant.image" width="100px" height="100px"/>
              <h1 class="text-white">{{tenant.sch_name}}</h1> 
            </div>
           <div class="main-card mb-3 mt-3 card">
            <VueElementLoading :active="admLoading" spinner="line-scale" color="var(--primary)" />
            <div class="card-header-tab card-header">
                <div class="card-header-title font-size-lg text-capitalize font-weight-normal">
                <i class="header-icon lnr-list icon-gradient bg-amy-crisp"></i>
                  <h5>Open Admissions</h5>
                </div>
            </div>
            <div class="card-body">
             <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                    <thead>
                        <tr>
                        <th>#</th>
                        <th>School</th>
                        <th >Application Batch</th>
                        <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for= "(adm, index) in admission" :key ="adm.id">
                            <td>{{index+1}}</td>
                            <td>{{adm.sub_sch_name}}</td>
                            <td>{{adm.sesname}} {{adm.prog_name}} ( {{adm.batchname}} )</td>
                            <td>
                                <inertia-link
                                class="btn-lg btn btn-primary"
                                :href="$route('admission.application.form',{id: adm.batchid})"
                                >Apply Now
                                </inertia-link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
      </b-col>
     </b-col>
    </b-row>
  </div>
</template>
<script>
import Vue from "vue";
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    my_modal: Object,
  },
  components: {
    VueElementLoading,
  },
  data () {
    return {
    admLoading:false,
    tenant: {},
    colorScheme: "",
    admission: {}
  }},
  methods: {
    getTenant(){
      axios
        .get(this.$route("app.tenant.details"))
        .then(res => {
             this.colorScheme = JSON.parse(res.data.colorScheme);
              this.tenant = res.data;
        }) 
    },
    getAdmission() {
      this.admLoading = true;
      axios
        .get("/admission/open-admissions")
        .then((res) => {
          this.admission = res.data;
        })
        .catch((err) => {
          // swal("Error", "Unable to fetch subscriptions", "error");
        })
        .finally(() => {
          this.admLoading = false;
        });
    },
  },
  created() {
    this.getTenant();
    this.getAdmission();
  }

}
</script>