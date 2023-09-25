<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="addCategory">
          <div class="row mb-3 mt-3">
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Category Name</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Name of category"
                    v-model="form.cat_name"
                    name="cat_name"
                    :class="{ 'is-invalid': form.errors.has('cat_name') }"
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
                    name="status"
                    v-model="form.status"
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
},
data() {
    return {
    loading:false,
    form: new Form({
        cat_name:"",
        status:"",
    }),
    }
},
methods:{
    addCategory(){
        this.loading = true;
        this.form
            .post("/homework/admin/settings/add-category")
            .then((data)=> {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["Homework Category"]), "Success"
                );
                this.$emit("cat-created");
                this.closeMe();
            })
            .catch((err) => {
                this.loading = false;
                this.$swal("Error", "Category Creation Failed", "error")
            })
    },
    closeMe() {
        this.$bvModal.hide("add-category");
    },
}

}
</script>

<style scoped>

</style>