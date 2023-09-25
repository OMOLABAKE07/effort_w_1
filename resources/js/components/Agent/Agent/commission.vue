<template>
  <div class="main-card card">
   <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
     <form @submit.prevent="updateCommission">
         <div class="card-body">
            <div>
              <div class="alert alert-info">
                {{info}}
              </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Referrer Name</span>
                    </div>
                    <input type="text" class="form-control" v-model="$page.auth.user.org_name" disabled/>
                </div>
                <div class="input-group mb-3">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Referrer Commission %</span>
                    </div>
                    <input type="text" class="form-control" v-model="$page.auth.user.commission" disabled/>
                </div>
                <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Set Commission %</span>
                    </div>
                    <input type="number" class="form-control" v-model="agent_form_details.commission" min="0" max="100" required />
                      <div class="input-group-append">
                      <span class="input-group-text">of {{$page.auth.user.commission}}%</span>
                    </div>
                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-warning btn-sm">Update</button>
            </div>
          </div>
    </form>
  </div>
</template>

<script>
import Vue from 'vue'
import VueMask from 'v-mask';
Vue.use(VueMask);
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

export default {
  name: "Commission",
  props: {
    agent: {},
    my_modal: Object
  },
  components: {
    VueElementLoading
  },
  data: function() {
      return {
        agent_form_details: {
            commission: "",
            id : "",
        },
        loading: false,
        info : "",
        message: ""
      }
  },
  methods: {
    updateCommission() {
      this.loading = true;
      this.$inertia
        .visit(this.$route("agent.agent.commission"), {
          method: "post",
          data: this.agent_form_details,
          replace: true,
          preserveState: true,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          this.loading = false;
          toastr["success"](this.message, "Success");

          this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
        });
    },

    closeMe() {
      this.my_modal.hide("edit-commission");
    }
  },

 created: function() {
    this.agent_form_details = {
      commission: this.agent.commission,
      id: this.agent.id,
    };
  },
  mounted: function() {
    this.info = this.getMessage('agentSetCommissionInfo' , [this.$page.auth.user.commission+'%']);
    this.message = this.getMessage('editSuccess',['School Details']);
  },
};
</script>

<style scoped>
</style>
