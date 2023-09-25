<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="editInstallment">
          <div class="row mb-3 mt-3">
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">First Installment</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="In Percentage (%)"
                    v-model="form.inst1"
                    name="inst1"
                    :class="{ 'is-invalid': form.errors.has('inst1') }"
                    required
                    />
                    <has-error :form="form" field="inst1"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Second Installment</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="In Percentage (%)"
                    v-model="form.inst2"
                    name="inst2"
                    :class="{ 'is-invalid': form.errors.has('inst2') }"
                    required
                    />
                    <has-error :form="form" field="inst2"></has-error>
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
import swal from "sweetalert";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";
export default {
    components:{
        VueElementLoading,
    },
    props:{
        install:Object,
    },
    data() {
        return {
        loading:false,
        form: new Form(
            this.install,
        ),
        }
    },
    methods:{
        editInstallment() {
            this.loading = true;
            this.form
                .post("/bursary/instalment/edit")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Pay Installment"]),
                    "Success"
                );
                this.$emit("install-Edited");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    err.response.data.message,
                    "error"
                );
                // console.log(err)
                });
    },
        closeMe() {
            this.$bvModal.hide("edit-install");
        },
    }

}
</script>

<style scoped>

</style>