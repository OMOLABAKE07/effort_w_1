<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="addPayName" @keydown="form.onKeydown($event)">
      <div class="row mb-3">
        <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Name</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.name"
              name="name"
              :class="{ 'is-invalid': form.errors.has('name') }"
              required
            />
            <has-error :form="form" field="name"></has-error>
          </div>
        </div>

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Settlement Bank Name</span>
                </div>
                <select class="form-control custom-select" v-model="form.bank" name="bank">
                  <option value>-- Choose Bank --</option>
                  <option
                    v-for="bank in banks.data"
                    :key="bank.id"
                    :value="bank.code + ', ' + bank.name "
                  >{{bank.name}}</option>
                </select>
                <has-error :form="form" field="bank"></has-error>
            </div>
        </div>

         <div class="col-sm-12 mb-3">
            <small class="text-info" v-if="$page.tenant.agent.org_name == 'WEMA BANK' && form.account_number">
              <b>Note: This  will be used as the default settlement account for all fees collection</b>
            </small>
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Settlement Account Number</span>
                </div>
                <input
                    type="text"
                    class="form-control"
                    v-model="form.account_number"
                    name="account_number"
                    id="accnt"
                    :class="{ 'is-invalid': form.errors.has('account_number') }"
                    required
                  />
                <has-error :form="form" field="account_number"></has-error>
            </div>
        </div>

        <!-- <div class="col-sm-12 mb-3">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Revenue Code</span>
            </div>
            <input
              type="text"
              class="form-control"
              v-model="form.rev_code"
              name="rev_code"
              :class="{ 'is-invalid': form.errors.has('rev_code') }"
              required
            />
            <has-error :form="form" field="rev_code"></has-error>
          </div>
        </div> -->

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Pay Option</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.pay_option"
                :class="{ 'is-invalid': form.errors.has('pay_option') }"
                >
                <option>-Choose-</option>
                <option value="COMPULSORY">Compulsory</option>
                <option value="OPTIONAL">Optional</option>
                </select>
                <has-error :form="form" field="pay_option"></has-error>
            </div>
        </div> 

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Fee Bearer</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.fee_bearer"
                :class="{ 'is-invalid': form.errors.has('fee_bearer') }"
                >
                <option>-Choose-</option>
                <option value="client">Client</option>
                <option value="merchant">Merchant</option>
                </select>
                <has-error :form="form" field="fee_bearer"></has-error>
            </div>
        </div>              

        <div class="col-sm-12 mb-3">
            <div class="input-group">
                <div class="input-group-prepend">
                <span class="input-group-text">Status</span>
                </div>
                <select
                class="custom-select form-control"
                v-model="form.status"
                :class="{ 'is-invalid': form.errors.has('status') }"
                >
                <option>-Choose-</option>
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
                </select>
                <has-error :form="form" field="status"></has-error>
            </div>
        </div>
        
        <div class="col-sm-12 mb-3">            
            <b-form-group label="Access to this module depends on an updated payment on this pay name.">
            <b-form-checkbox-group id="checkbox-group-2" v-model="form.modules" name="modules">
                <b-form-checkbox v-for="mod in moduleList" :key="mod.pac_code" :value="mod">{{mod.pac_name}}</b-form-checkbox>
            </b-form-checkbox-group>
            </b-form-group>
        </div>

        <div class="col-md-12 mb-3">
          <b-button variant="primary" type="submit" class="float-right">Save</b-button>
          <button type="button" class="mr-2 btn btn-link btn-sm float-right" @click="closeMe">Cancel</button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
  components: {
    VueElementLoading,
  },
  props: {
    my_modal: Object,
  },
  data: function () {
    return {
      form: new Form({
        name: "",
        account_number: "",
        pay_option: "",
        rev_code: "",
        status: "", 
        modules: [],
        bank: "",
        fee_bearer: "",
      }),
      banks: '',
      moduleList: '',
      Loading: false,
    };
  },

  methods: {
      closeMe() {
        this.my_modal.hide("add-paynamet");
      },
      getAllBankNames() {
        this.Loading = true;
        axios
          .get(this.$route("agent.banks"))
          .then(res => {
            this.banks = res.data;
            if(this.$page.tenant.agent.org_name == 'WEMA BANK') {
              this.banks.data = this.banks.data.filter(e => e.code == '035')
              this.form.bank  = "035, Wema Bank"
              if(this.$page.tenant.settlement_account) {
                this.form.account_number = this.$page.tenant.settlement_account
                document.getElementById('accnt').disabled = true;
              }
            }
          })
          .catch(err => {
            swal("Error", "Unable to fetch Bank Data ", "error");
          })
          .finally(er => {
            this.Loading = false;
          });
      },
      getAllClientModule() {
        this.Loading = true;
        axios
          .get(this.$route("app.client.modules"))
          .then(res => {            
            this.moduleList = res.data;
          })
          .catch(err => {
            swal("Error", "Unable to fetch Bank Data ", "error");
          })
          .finally(er => {
            this.Loading = false;
          });
      },
      addPayName(){
           this.Loading = true;
            this.form
                .post("/bursary/payment-name/create")
                .then(({ data }) => {
                this.Loading = false;
                toastr["success"](this.getMessage("createSuccess", ["Payment Name"]),"Success");
                this.$emit("paymentNameCreated");
                this.closeMe();
                })
                .catch((err) => {
                this.Loading = false;
                this.$swal("Error",err.response.data.message,"error");
                });
      }
    },
  mounted() {
      this.getAllBankNames();
      this.getAllClientModule();
  },
};
</script>

<style scoped>
</style>