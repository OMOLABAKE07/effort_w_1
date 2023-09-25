<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="editnomen">
          <div class="row mb-3 mt-3">
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Position Name</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Name of category"
                    v-model="form.position_name"
                    name="name"
                    :class="{ 'is-invalid': form.errors.has('position_name') }"
                    required
                    />
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Status</span>
                    </div>
                    <select class="form-control custom-select"
                    v-model="form.status"
                    name="status"
                    :class="{ 'is-invalid': form.errors.has('status') }"
                    >
                        <option value="">--Select Status--</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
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
        nomen:Object,
    },
    data() {
        return {
        loading:false,
        form: new Form(
            this.nomen,
        ),
        }
    },
    methods:{
        editnomen(){
            this.loading = true;
            this.form
                .post(this.$route('result.edit.nomenclature'))
                .then((data) => {
                    this.loading = false;
                    toastr["success"](
                        this.getMessage("editSuccess", ["Nomenclature"]),
                        "Success"
                    );
                    this.$emit("nomen-edited");
                    this.closeMe();
                })
                .catch((err) => {
                    this.loading = false;
                    this.$swal(
                        "Error",
                        "unable to edit nomenclature",
                        "error"
                    )
                })
        },
        closeMe() {
            this.$bvModal.hide("edit-nomen");
        },
    },
    mounted(){
        // console.log(this.form);
    }

}
</script>

<style scoped>

</style>