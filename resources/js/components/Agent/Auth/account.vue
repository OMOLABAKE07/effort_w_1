<template>
  <div class="main-card card">
    <VueElementLoading :active="AccountDetailsLoading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="checkAccount">
      <div class="card-body">
        <div>
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Select Bank Name</span>
            </div>
            <select class="form-control custom-select" v-model="agent.bank_code">
              <option value>-- Choose Bank --</option>
              <option
                v-for="bank in banks.data"
                :key="bank.id"
                :value="bank.code + ', ' + bank.name "
              >{{bank.name}}</option>
            </select>
          </div>
          {{validationError('bank_code')}}
          <div class="input-group mb-3">
            <div class="input-group-prepend">
              <span class="input-group-text">Account Number</span>
            </div>
            <input type="number" class="form-control" v-model="agent.account_number" required />
          </div>
          {{validationError('account_number')}}
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-primary btn-sm">Resolve</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  name: "account-details",
  props: {
    agent: {},
    states: {},
    my_modal: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading
  },
  data: () => ({
    agents: {},
    current_agent: null,
    AccountDetailsLoading: false,
    banks: {}
  }),
  methods: {
    setCurrent(agent) {
      this.current_agent = agent;
    },

    ///////function to send request to resoves account
    async checkAccount() {
      ////set loader to true, get form data
      this.AccountDetailsLoading = true;
      //////get bank name and bank code
      var bank_details;
      bank_details = this.agent.bank_code;
      bank_details = bank_details.split(", ");

      ///////set form data
      let data = new FormData();
      data.append("account_number", this.agent.account_number);
      data.append("bank_code", bank_details[0]);
      /////use axios to send post rerquest
      axios({
        method: "post",
        url: this.$route("agent.agent.resolve_account"),
        data: data
      })
        .then(response => {
          this.AccountDetailsLoading = false;
          //handle success
          //////check if the action return true
          if (response.data.status == false) {
            /////if no
            this.$swal(
              "Account Error",
              "Could not resolve account name. Check details and try again",
              "error"
            );
          } else {
            ///////if returns true show the user his bank details to confirm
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
                "<b>Bank Name:</b> " +
                bank_details[1],
              type: "info",
              showCancelButton: true,
              confirmButtonText: "Yes Continue!",
              cancelButtonText: "No, Exit!",
              cancelButtonColor: "#d92550",
              showCloseButton: true,
              showLoaderOnConfirm: true
            }).then(result => {
              ///////////if the user clicks on continue
              if (result.value) {
                let save_data = new FormData();
                save_data.append("account_number",response.data.data.account_number);
                save_data.append("bank_code", bank_details[0]);
                save_data.append("bank_name", bank_details[1]);
                save_data.append("account_name",response.data.data.account_name);
                save_data.append("id", this.agent.id);
                axios({
                  method: "post",
                  url: this.$route("agent.agent.save_account"),
                  data: save_data
                })
                  .then(res => {
                    this.$swal(
                      "Success",
                      "Account Details Updated Successfully",
                      "success"
                    );
                    this.$inertia.reload({
                      method: "get",
                      data: {},
                      preserveState: false,
                      preserveScroll: false,
                      only: []
                    });
                  })
                  .catch(err => {
                    this.$swal(
                      "Error",
                      "Error Saving Account, Try Again",
                      "error"
                    );
                  });
              } else {
                swal("Cancelled", "No action made", "error");
              }
            });
          }
        })
        .catch(response => {
          //handle error
          this.AccountDetailsLoading = false;
          this.$swal("Error", "Error resolving account, Try again", "error");
        });
    },
    closeMe() {
      this.my_modal.hide("account-details");
    },  
    getAllBankNames() {
      this.AccountDetailsLoading = true;
      axios
        .get(this.$route("agent.banks"))
        .then(res => {
          this.banks = res.data;
        })
        .catch(err => {
          swal("Error", "Unable to fetch Bank Data ", "error");
        })
        .finally(er => {
          this.AccountDetailsLoading = false;
        });
    }
  },

  mounted: function() {
    this.getAllBankNames();
  }
};
</script>

<style scoped>
</style>