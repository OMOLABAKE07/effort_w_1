<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateAgent">
      <div class="card-body">
        <div class="row">
           <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Organization Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.org_name" required 
                  :class="{ 'is-invalid': form.errors.has('org_name') }" name="org_name"
                />
              <has-error :form="form" field="org_name"></has-error>
              </div>
              <p style="color:red">{{validationError('org_name')}}</p>
           </div>
           
           <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Organization Title</span>
                </div>
                <input type="text" class="form-control" v-model="form.org_title" required
                :class="{ 'is-invalid': form.errors.has('org_title') }" name="org_title"
                />
                <has-error :form="form" field="org_title"></has-error>
              </div>
              <p style="color:red">{{validationError('org_title')}}</p>
           </div>

           <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Agent Name</span>
                </div>
                <input type="text" class="form-control" v-model="form.name" required 
                  :class="{ 'is-invalid': form.errors.has('name') }" name="name"
                />
                <has-error :form="form" field="name"></has-error>
              </div>
              <p style="color:red">{{validationError('name')}}</p>
           </div>

            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Agent Email</span>
                </div>
                <input type="email" class="form-control" v-model="form.email" required 
                  :class="{ 'is-invalid': form.errors.has('email') }" name="email"
                />
                <has-error :form="form" field="email"></has-error>
              </div>
              <p style="color:red">{{validationError('email')}}</p>
            </div>

            <div class="col-sm-6">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Agent Phone</span>
                  </div>
                  <input type="text" class="form-control" placeholder="(+234)-801-2345-678" v-mask="'(+###)-###-####-###'" 
                  v-model="form.phone" required 
                    :class="{ 'is-invalid': form.errors.has('phone') }" name="phone"
                  />
                  <has-error :form="form" field="phone"></has-error>
                </div>
                <p style="color:red">{{validationError('phone')}}</p>
            </div>

            <div class="col-sm-12">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Contact Address</span>
                </div>
                <textarea class="form-control" v-model="form.address" required
                  :class="{ 'is-invalid': form.errors.has('address') }" name="address"
                ></textarea>
                <has-error :form="form" field="address"></has-error>
              </div>
              <p style="color:red">{{validationError('address')}}</p>
            </div>

            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">State Filter</span>
                </div>
                <select class="form-control custom-select" v-model="form.state" @change="getLga()">
                <option value="">-- Choose --</option>
                <option
                  v-for="state in states"
                  :key="state.id"
                  :value="state.id"
                >{{state.stname}}</option>
              </select>
              </div>
              <p style="color:red">{{validationError('state')}}</p>
            </div>

            <div class="col-sm-6">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text" v-if="getLgaLoading == true">
                    <i class="fa fa-spinner fa-pulse fa-1x"></i>
                  </span>
                <span class="input-group-text" v-else>Lga</span>
                </div>
                <select class="form-control custom-select" v-model="form.lga_id">
                  <option>-- Choose --</option>
                  <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
                </select>
              </div>
              <p style="color:red">{{validationError('lga_id')}}</p>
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
  name: "edit-agent",
  props: {
    agent: {},
    states: {},
    my_modal: Object
  },
  components: {
    VueElementLoading
  },
  data: () => ({
    form: new Form({
      org_name: "",
      org_title:"",
      name: "",
      phone: "",
      email: "",
      address: "",
      state : "",
      lga_id : "",
      id : "",
    }),
    getLgaLoading: false,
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
      // let data = new FormData();
      // data.append("org_name", this.agent_details.org_name);
      // data.append("org_title", this.agent_details.org_title);
      // data.append("name", this.agent_details.name);
      // data.append("phone", this.agent_details.phone);
      // data.append("email", this.agent_details.email);
      // data.append("address", this.agent_details.address);
      // data.append("lga_id", this.agent_details.lga_id);
      // data.append("id", this.agent_details.id);

      // this.$inertia
      //   .visit(this.$route("agent.agent.update"), {
      //     method: "post",
      //     data: data,
      //     replace: true,
      //     preserveState: true,
      //     preserveScroll: false,
      //     only: []
      //   })
      //   .then(() => {
      //     this.$swal(
      //         "Agent Updated",
      //         this.getMessage("updateAgentSuccess"),
      //         "success"
      //       );
      //     this.$inertia.reload({
      //         method: "get",
      //         data: {},
      //         preserveState: false,
      //         preserveScroll: false,
      //         only: []
      //       });
      //   });

        this.form
          .post(this.$route("agent.agent.update"))
          .then(({ data }) => {
            //handle success
            this.loading = false;
            this.$swal(
              "Agent Updated",
              this.getMessage("updateAgentSuccess"),
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: [],
            });
          })
          .catch(() => {
            //handle error
            this.loading = false;
            this.$swal("Error", this.getMessage("agentUpdatedError"), "error");
          })
    },

    getLga() {
      this.getLgaLoading = true;
      axios
        .get(this.$route("app.lgas", this.form.state))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
          swal("Error", this.getMessage("fetchLgaError"), "error");
        })
        .finally(() => {
          this.getLgaLoading = false;
        });
    },

    getAllAgents(filters = null) {
      axios
        .post(this.$route("agent.agents"), { filters: filters })
        .then(res => {

          this.agents = res.data;
        })
        .catch(err => {
          swal("Error", this.getMessage("fetchStateError"), "error");
        });
    },
    get_referer() {
      axios
        .get(this.$route("agent.agent.referer"))
        .then(res => {
          this.referrers = res.data;
        })
        .catch(err => {
          swal("Error! ", err.message, "danger");
        });
    },

    closeMe() {
      this.my_modal.hide("edit-agent");
    }
  },

  mounted: function() {
    this.form.org_name = this.agent.org_name;
    this.form.org_title = this.agent.org_title;
    this.form.name = this.agent.name;
    this.form.email = this.agent.email;
    this.form.phone = this.agent.phone;
    this.form.address = this.agent.address;
    this.form.lga_id = this.agent.lga_id;
      //referer: this.agent.referer,
    this.form.id = this.agent.id;
    this.form.state = this.agent.state_lga.state_id;
    this.getAllAgents();
    //this.get_referer();
    this.getLga();

  }
};
</script>

<style scoped>
</style>
