<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updatePayName" @keydown="form.onKeydown($event)">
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
    payname: {},
  },
  data: function () {
    return {
      form: new Form({
        name: this.payname.name,
        pay_option: this.payname.pay_option,
        fee_bearer: this.payname.fee_bearer,
        modules: JSON.parse(this.payname.modules),
        id: this.payname.id,
      }),
      banks: '',
      moduleList: '',
      Loading: false,
    };
  },

  methods: {
      closeMe() {
        this.my_modal.hide("edit-payname");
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
      updatePayName(){
           this.Loading = true;
            this.form
                .post("/bursary/payment-name/update")
                .then(({ data }) => {
                this.Loading = false;
                toastr["success"](this.getMessage("SuccessMessage"),"Success");
                this.$emit("paymentNameUpdated");
                this.closeMe();
                })
                .catch((err) => {
                this.Loading = false;
                this.$swal("Error",err.response.data.message,"error");
                });
      }
    },
  mounted() {
      this.getAllClientModule();
  },
};
</script>

<style scoped>
</style>