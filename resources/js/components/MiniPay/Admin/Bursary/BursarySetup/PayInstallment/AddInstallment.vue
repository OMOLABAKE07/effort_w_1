<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="createInstallment">
          <div class="row mb-3 mt-3">
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">First Installment</span>
                    </div>
                    <input
                    type="number"
                    class="form-control"
                    placeholder="In Percentage (%)"
                    v-model="form.first_installment"
                    name="first_installment"
                    :class="{ 'is-invalid': form.errors.has('first_installment') }"
                    required
                    />
                    <has-error :form="form" field="first_installment"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Second Installment</span>
                    </div>
                    <input
                    type="number"
                    class="form-control"
                    placeholder="In Percentage (%)"
                    v-model="form.second_installment"
                    name="second_installment"
                    :class="{ 'is-invalid': form.errors.has('second_installment') }"
                    required
                    />
                    <has-error :form="form" field="second_installment"></has-error>
                </div>
            </div>
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                    </div>
                    <select class="form-control custom-select"
                    name="status"
                    v-model="form.status"
                    :class="{ 'is-invalid': form.errors.has('status') }"
                    >
                        <option value="">--Select Status--</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <has-error :form="form" field="status"></has-error>
                </div>
            </div>               
            <div class="col-md-12">                
                <button type="submit" class="btn btn-primary btn-sm  float-right" >Save</button>
                <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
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
    components:{
        VueElementLoading,
    },
    data() {
        return {
        loading:false,
        form: new Form({
            first_installment: "",
            second_installment: "",
            status: "",
      }),
        }
    },
    methods:{
        createInstallment() {
            this.loading = true;
            this.form
                .post("/bursary/instalment/create")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["Pay Installment"]),
                    "Success"
                );
                this.$emit("install-Created");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Not Saved",
                    err.response.data.message,
                    "error"
                );
                // console.log(err)
                });
    },
        closeMe() {
            this.$bvModal.hide("add-install");
        },
    }

}
</script>

<style scoped>

</style>