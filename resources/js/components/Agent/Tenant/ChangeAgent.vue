<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="changeAgent">
      <div class="card-body">
        <div class="alert alert-info">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Select Agent</span>
            </div>
            <select class="form-control custom-select" v-model="form.agent">
              <option v-if="$page.auth.user.access_level == 1" :value="$page.auth.user.id">
                {{$page.auth.user.org_title}} - {{$page.auth.user.org_name}}
              </option>
              <option
                v-for="ag in agents"
                :key="ag.id"
                :value="ag.id"
              >{{ag.org_title}} - {{ag.org_name}} ({{ag.name}})</option>
            </select>
          </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Change Agent</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  name: "attach-plan",
  props: {
    my_modal: Object,
    agents:Array,
    tenant:Object,

  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
      return {
        loading: false,
        form:new Form({
         agent:'',
         id:this.tenant.id
        })
      }
  },
  methods: {
    changeAgent(){
      this.loading = true
      this.form
        .post("/agent/tenant/change_agent")
        .then(({ data }) => {
         this.$emit("agentChanged");
          toastr["success"](
            this.getMessage("editSuccess",['Tenant Details']),
            "Success"
          );
          this.closeMe();
        })
        .catch((err) => {
        toastr["success"](
           this.getMessage("editFailed",['Tenant Details']),
            "Error"
          );
        })
        .finally(() => {
           this.loading = false;
        });
    },
    closeMe() {
      this.my_modal.hide("change-agent");
    }
  },
  mounted() {
    this.form.agent = this.tenant.agent.id;
  },
};
</script>

<style scoped>
</style>