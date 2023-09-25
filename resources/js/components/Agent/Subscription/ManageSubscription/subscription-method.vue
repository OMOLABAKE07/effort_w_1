<template>
  <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="updateSubMethod">
      <div class="card-body">
        <div class="row">
            <div class="col-sm-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Subscription Method</span>
                    </div>
                    <select class="form-control custom-select" v-model="form.subMethod">
                        <option value>--Choose--</option>
                        <option value="plan">Plan</option>
                        <option value="per_user">Per User</option>
                    </select>
                </div>
            </div>
            <div class="col-sm-12" v-if="form.subMethod == 'per_user'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Amount per User</span>
                    </div>
                    <input type="text" class="form-control" v-model="form.subAmount">
                </div>
            </div>
        </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button type="submit" class="btn btn-success btn-sm">Update</button>
      </div>
    </form>
  </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";
export default {
  name: "update-subscription-method",
  props: {
    my_modal: Object,
    loading: false,
    subSchool: Object
  },
  components: {
    VuePerfectScrollbar,
    VueElementLoading,
  },
  data() {
      return {
          loading: false,
          form:{
              subMethod: this.subSchool.subscription_method,
              subAmount: this.subSchool.subscription_amount,
              tenant: this.subSchool.school.sch_title,
              subId: this.subSchool.id
          }
      }
  },
  methods: {
    updateSubMethod(){
        this.loading = true;
        axios.post('/agent/tenant/sub-schools/subscription-method', this.form)
            .then((res) => {
                toastr["success"](
                    this.getMessage("SuccessMessage"),
                    "success"
                );
                this.$emit('method-updated');
                this.closeMe();
            })
            .catch(err => {
                swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => this.loading = false);
    },
    closeMe() {
      this.my_modal.hide("subscription-method");
    }
  }
};
</script>

<style scoped>
</style>