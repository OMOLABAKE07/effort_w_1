<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateAgent">
      <div class="card-body">
      <h6 v-if="referrers">
        <b>Current Referrer: </b> {{agent_details.referer_name}}
      </h6>
        <div class="alert alert-info">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Referer</span>
            </div>
            <select class="form-control custom-select" v-model="agent_details.referer">
              <option value>--Choose--</option>
              <option
                v-for="referrer in referrers"
                :key="referrer.id"
                :value="referrer.id"
              >{{referrer.name}}</option>
            </select>
          </div>
          {{validationError('phone')}}
          <br />
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Set Referer</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  name: "manage-referer",
  props: {
    agent: {},
    states: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data: () => ({
    agent_details: {
      name: "",
      phone: "",
      email: "", 
      address: "",
      referer: "",
      referer_name: "",
      state : "",
      lga_id : "",
      id : "",
    },
    loading: false,
    agents:{},
    lgas:{},
    referrers: {},
    filter:{},
    current_agent: null,
  }),
  methods: {
    setCurrent(agent) {
      this.current_agent = agent;
    },
    async updateAgent() {
      this.loading = true;
      let data = new FormData();
      data.append("referer", this.agent_details.referer);
      data.append("id", this.agent_details.id);

      this.$inertia
        .visit(this.$route("agent.agent.updatereferer"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: false,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          this.$swal(
              "Agent Updated",
              this.getMessage("updateAgentReferrerSuccess"),
              "success"
            );
        });
    },

    getLga() {
      axios
        .get(this.$route("app.lgas", this.agent_details.state))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
          swal("Error", this.getMessage("fetchLgaError"), "error");
        });
    },

    getAllAgents(filters = null) {
      axios
        .post(this.$route("agent.agents"), { filters: filters })
        .then(res => {
          this.agents = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch State Data ", "error");
        });
    },
    get_referer() {
      axios
        .get(this.$route("agent.agent.referer", this.agent.id))
        .then(res => {
          this.referrers = res.data;

          res.data.forEach(refer => {

              if(refer.id == this.agent_details.referer){
                  this.agent_details.referer_name = refer.name
              }

          });
        })
        .catch(err => {
          swal("Error! ", err.message, "danger");
        });
    },

    closeMe() {
      this.my_modal.hide("manage-referer");
    }
  },

  mounted: function() {
    this.agent_details = {
      name: this.agent.name,
      email: this.agent.email,
      phone: this.agent.phone,
      address: this.agent.address,
      lga_id: this.agent.lga_id,
      referer: this.agent.referer,
      id: this.agent.id,
      state: this.agent.state_lga.state_id,
    };
    this.getAllAgents();
    this.get_referer();
    this. getLga();
    
  }
};
</script>

<style scoped>
</style>