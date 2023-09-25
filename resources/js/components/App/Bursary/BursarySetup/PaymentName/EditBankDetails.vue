<template>
  <div>
    <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="EditBankDetails" @keydown="form.onKeydown($event)">
      <div class="row mb-3">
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

        <div class="col-sm-12 mb-3">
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
import swal from "sweetalert";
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
        account_number: this.payname.account_number,
        bank: this.payname.bank_code + ', ' + this.payname.bank_name,
        rev_code: this.payname.rev_code,
        id: this.payname.id,
      }),
      banks: '',
      Loading: false,
    };
  },

  methods: {
      closeMe() {
        this.my_modal.hide("edit-bank-details");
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
      EditBankDetails(){
      //get bank name and bank code
      var bank_details;
      bank_details = this.form.bank;
      bank_details = bank_details.split(", ");

           this.Loading = true;
            this.form
                .post("/bursary/payment-name/edit/bank-details")
                .then(response => {
            //if no
            if (response.data.status == false) {
              this.Loading = false;
            this.$swal(
              "Account Error",
              "Could not resolve account name. Check details and try again!!!!!",
              "error"
            );
          } else {
            //if returns true show the user his bank details to confirm
            this.$swal({
              icon: "info",
              title: "Your Account Details",
              html:
                "<b>Account Name:</b> " +
                response.data.data.account_name +
                "<br>" +
                "<b>Account Number:</b> " +
                response.data.data.account_number +
                "<br>" +
                "<b>Bank Name:</b> " 
                + bank_details[1],
              type: "info",
              showCancelButton: true,
              confirmButtonText: "Yes Continue!", 
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
              showLoaderOnConfirm: true
            }).then(result => {
              //if the user clicks on continue
              if (result.value) {
                this.form
                .post("/bursary/payment-name/save/bank-details")
                .then(response => {
                  this.Loading = false;
                  toastr["success"](this.getMessage("SuccessMessage"),"Success");
                  this.$emit("bankdetailsUpdated");
                  this.closeMe();
                })
                    }
                  });
                }
                })
                .catch((err) => {
                this.Loading = false;
                this.$swal("Error",err.response.data.message,"error");
                });
      }
    },
  mounted() {
      this.getAllBankNames();
  },
};
</script>

<style scoped>
</style>