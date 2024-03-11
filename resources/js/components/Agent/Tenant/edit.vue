<template>
  <div class="main-card mb-3 card">
    <div class="card-body">
<VueElementLoading :active="EditTenantLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateTenant">
      <div class="row">
        <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Name</span>
              </div>
              <input type="text" class="form-control" v-model="tenant_details.tenant_name" required />
            </div>
            <p style="color:red">{{validationError('tenant_name')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Shortname</span>
              </div>
              <input
                type="text"
                class="form-control"
                v-model="tenant_details.tenant_short_name"
                @keydown.space.prevent
                required
                disabled
              />
            </div>
            <p style="color:red">{{validationError('tenant_short_name')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Institution Address</span>
              </div>
              <textarea class="form-control" v-model="tenant_details.address" required></textarea>
            </div>
            <p style="color:red">{{validationError('address')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator First Name</span>
              </div>
              <input type="text" class="form-control" v-model="tenant_details.admin_fname" required />
            </div>
            <p style="color:red">{{validationError('admin_fname')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Last Name</span>
              </div>
              <input type="text" class="form-control" v-model="tenant_details.admin_lname" required />
            </div>
            <p style="color:red">{{validationError('admin_lname')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Email</span>
              </div>
              <input
                type="email"
                class="form-control"
                v-model="tenant_details.admin_email"
                required
              />
            </div>
            <p style="color:red">{{validationError('admin_email')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Administrator Phone</span>
              </div>
              <input type="text" class="form-control" placeholder="(+234)-801-2345-678" v-mask="'(+###)-###-####-###'" v-model="tenant_details.admin_phone" required />
            </div>
            <p style="color:red">{{validationError('admin_phone')}}</p>
          </div>
          <div class="col-sm-6">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">State Filter</span>
              </div>
              <select
                class="form-control custom-select"
                v-model="tenant_details.state"
                @change="getLga()"
              >
                <option value>-- Choose --</option>
                <option v-for="state in states" :key="state.id" :value="state.id">{{state.stname}}</option>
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
              <select class="form-control custom-select" v-model="tenant_details.lga_id">
                <option>-- Choose --</option>
                <option v-for="lga in lgas" :key="lga.id" :value="lga.id">{{lga.lganame}}</option>
              </select>
            </div>
            <p style="color:red">{{validationError('lga_id')}}</p>
          </div>
          <div class="col-sm-12">
            <div class="input-group">
              <div class="input-group-prepend">
                <span class="input-group-text">Module Type</span>
              </div>
              <select class="form-control custom-select" v-model="tenant_details.payModuleType">
                <option value="">-- Choose --</option>
                <option value="full">School Manager</option>
                <option value="mini">School Pay</option>
              </select>
            </div>
            <p style="color:red">{{validationError('payModuleType')}}</p>
          </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-warning btn-sm">Update</button>
      </div>
      </form>
    </div>
  </div>
</template>

<script>
import Vue from 'vue'
import VueMask from 'v-mask';
Vue.use(VueMask);
import VueElementLoading from "vue-element-loading";
export default {
  props: {
    tenant_details: Object,
    my_modal: Object,
    states: {},
  },
  components: {
    VueElementLoading
  },
  data: () => ({
    EditTenantLoading : false,
    getLgaLoading: false,
    lgas : '',
    message : ''


  }),

  mounted: function() {
    this.tenant_details.lga_id = this.tenant_details.lga_id
    this.tenant_details.state = this.tenant_details.state_lga.state_id
    if(this.tenant_details.modular != null) {
      let modulez = JSON.parse(this.tenant_details.modular);
      modulez.forEach(element => {
        if(element == 'mini_pay') {
          this.tenant_details.payModuleType = 'mini'
        } 
      });
    } else {
      this.tenant_details.payModuleType = ''
    }
    this. getLga();
    this.message = this.getMessage('agentSetCommissionSuccess');
    
  },
  methods: {
    getLga() {
      this.getLgaLoading = true
      axios
        .get(this.$route("app.lgas", this.tenant_details.state))
        .then(res => {
          this.lgas = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch Local Govt Data ", "error");
        })
        .finally(() => this.getLgaLoading =  false);
    },
   async updateTenant() {
      this.EditTenantLoading = true;
      let data = new FormData();
      data.append("name", this.tenant_details.tenant_name);
      data.append("address", this.tenant_details.address);
      data.append("lname", this.tenant_details.admin_lname);
      data.append("fname", this.tenant_details.admin_fname);
      data.append("email", this.tenant_details.admin_email);
      data.append("phone", this.tenant_details.admin_phone);
      data.append("stname", this.tenant_details.state);
      data.append("lga", this.tenant_details.lga_id);
      data.append("payModuleType", this.tenant_details.payModuleType);
      data.append("id", this.tenant_details.id);

      this.$inertia
        .visit(this.$route("agent.tenant.update"), {
          method: "post",
          data: data,
          replace: true,
          preserveState: false,
          preserveScroll: false,
          only: []
        })
        .then(() => {
          if (Object.entries(this.$page.errors).length > 0) {
            this.$swal("Validation Error", "Error Submiting Form ", "error");
             this.EditTenantLoading = false;
          } else {
            this.$swal(
              "Done",
              "School details updated successfully",
              "success"
            );
            this.$inertia.reload({
              method: "get",
              data: {},
              preserveState: false,
              preserveScroll: false,
              only: []
            });
          }
        });
    },

    closeMe() {
      this.my_modal.hide("edit-tenant");
    }
  }
};
</script>

<style scoped>
</style>
