<template>
  <div class="main-card card">
   <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
     <form @submit.prevent="updateDiscount">
         <div class="card-body">
            <div>
              <div class="alert alert-info">
                {{info}}
              </div>
                <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">Set Discount %</span>
                    </div>
                    <input type="number" class="form-control" v-model="form.discount" min="0" max="100" maxlength="3" required />
                      <div class="input-group-append">
                      <span class="input-group-text">of 100%</span>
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
  name: "Discount",
  props: {
    subscription: {},
    my_modal: Object
  },
  components: {
    VueElementLoading
  },
  data() {
      return {
        form: new Form({
            discount: this.subscription.discount,
            id : this.subscription.id,
        }),
        loading: false,
        info : "",
        message: ""
      };
  },
  methods: {
    updateDiscount() {
      this.loading = true;  
      
      this.form
        .post("/agent/discount")
        .then(({ data }) => {
          this.loading = false;
          toastr["success"](this.message, "Success");
          this.$emit("discountSet");
          this.closeMe();
        })
        .catch((err) => {
          this.loading = false;
          this.$swal(
            "Error",
            this.getMessage("createFailed", ["Discount"]),
            "error"
          );
        });
    },

    closeMe() {
      this.my_modal.hide("set-discount");
    }
  },

 created: function() {
    this.sub_form_details = {
      commission: this.subscription.discount,
      id: this.subscription.id,
    };
  },
  mounted: function() {
    this.info = this.getMessage('agentSetDiscountInfo');
    this.message = this.getMessage('editSuccess',['Subscription Discount']);
  },
};
</script>

<style scoped>
</style>
