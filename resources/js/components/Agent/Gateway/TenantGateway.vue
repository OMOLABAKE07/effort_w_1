<template>
  <div class="main-card card">
    <form @submit.prevent="saveGateway">
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
      <div class="card-body">
        <div class="row"> 
          <div class="col-md-12">
            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Select Gateway</span>
                </div>
                    <select  class="form-control custom-select" v-model="gateway_details.gateway_id" required>
                    <option value="">-- choose --</option>
                    <option v-for="(gt, index) in gateways" :key="index" :value="gt.id">{{gt.gateway_name}}</option>
                  </select>
              </div>
            </div>    
          </div>   

          <div class="col-md-12" v-if="GTCode != 'DontCreateGateway' && gateway_details.gateway_id">
            <div class="col-md-12 mb-3">
             <b class="text-warning">Already have an {{GTName}} Account? <span @click="DontCreateGateway()" style="cursor: pointer;">Click Here</span></b>
            </div>  
          </div>  

          <div class="col-md-12" v-if="GTCode == 'DontCreateGateway' && gateway_details.gateway_id">
            <div class="col-md-12 mb-3">
             <b class="text-info">Do not have an {{GTName}} Account? <span @click="CreateGateway()" style="cursor: pointer;">Click Here</span></b>
            </div>  
          </div>                               

          <div class="col-md-12" v-if="GTCode == 'DontCreateGateway'">
            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Merchant Id</span>
                </div>
                <input type="text" class="form-control" v-model="gateway_details.gateway_merchant_id" required />
              </div>
            </div> 

            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Public Key</span>
                </div>
                <input type="text" class="form-control" v-model="gateway_details.gateway_public_key" required />
              </div>
            </div>          

            
            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Private Key</span>
                </div>
                  <input type="text" class="form-control" v-model="gateway_details.gateway_private_key" required />
              </div>
            </div>                       
          </div>

          <div class="col-md-12" v-else>
            <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Select Bank</span>
                </div>
                    <select class="form-control custom-select" v-model="gateway_details.bank" name="bank" required>
                    <option value>-- Choose Bank --</option>
                    <option
                      v-for="bank in banks.data"
                      :key="bank.id"
                      :value="bank.code + ', ' + bank.name "
                    >{{bank.name}}</option>
                  </select>
              </div>
            </div> 

            <div class="col-md-12 mb-3">
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">Account Number</span>
                  </div>
                    <input type="text" class="form-control" v-model="gateway_details.account_number" required />
                </div>
            </div>
          </div>        

        <div class="col-md-12">
          <div class="col-md-12 mb-3">
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text">Currency</span>
                </div>
                    <select  class="form-control custom-select" v-model="gateway_details.currency" required>
                    <option value="">-- choose --</option>
                    <option value="NGN">NGN</option>
                    <option value="USD">USD</option>
                  </select>
              </div>
            </div> 
        </div>
      
        <div class="d-block text-right card-footer col-md-12">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
          <button type="submit" class="btn btn-primary btn-sm"> {{GTCode == 'DontCreateGateway' ? 'Save' : 'Create Payment Gateway Account'}}</button>
        </div>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {

  props: {
      tenant_details: {},      
      my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data(){
    return{
      loading : false,
      gateway_details: {},
      gateways: [],
      GTCode: 'CreateGateway',
      GTName: '',
      banks: [],
    }
  },
  methods: {

    closeMe() {
      this.my_modal.hide("gateway");
    },

    DontCreateGateway(){
        this.GTCode = 'DontCreateGateway';
    },
    CreateGateway(){
        this.GTCode = 'CreateGateway';
    },

    tenantGateway() {
      this.loading = true;
      var userType
      if (this.tenant_details.org_title) {
          userType = 'agent'
      } else {
          userType = 'tenant'
      }
      axios
        .get("/agent/tenant/gateway/"+this.tenant_details.id+"?user="+userType)
        .then(res => {
          this.gateway_details = res.data;
          if(this.gateway_details == ""){
              this.gateway_details = {}
          }
        })
        .catch(err => {
          swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },

      getAllGateways() {
        axios
          .post(this.$route("agent.gateways"))
          .then(res => {
            this.gateways = res.data.data;
          })
          .catch(err => {
            swal("Error", this.getMessage('failedMessage'), "error");
          })
          .finally(() => {
            this.loading = false;
          });
      },

       saveGateway() {
         this.loading = true;
         this.gateway_details.tenant_id = this.tenant_details.id
         this.gateway_details.gtcode = this.GTCode
         this.gateway_details.tenant_details = this.tenant_details
         this.gateway_details.userType = this.tenant_details.org_title ? 'agent' : 'tenant'
         
         let formData = new Form(this.gateway_details)
            formData.post('/agent/tenant/save/gateway')
            .then(res => {
              this.loading = false;
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: []
                });
            })
            .catch(err => {
              swal("Error", err.response.data.message, "error");
            })
            .finally(() => {
              this.loading = false;
            });
        },
         getAllBankNames() {
          this.loading = true;
          axios
            .get(this.$route("agent.banks"))
            .then(res => {
              this.banks = res.data;
            })
            .catch(err => {
              swal("Error", "Unable to fetch Bank Data ", "error");
            })
            .finally(er => {
              this.loading = false;
            });
        },



  },

  mounted: function() {
   this.tenantGateway();
   this.getAllGateways();
   this.getAllBankNames();
  },
   watch:{
        'gateway_details.gateway_id':function() {
            this.GTName = ""
            this.gateways.forEach(gt => {
                if(gt.id == this.gateway_details.gateway_id){
                  this.GTName = gt.gateway_name
                }
            });
        },         
    }
};
</script>

<style scoped>
</style>
