<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="editComment">
          <div class="row mb-3 mt-3">
                <div class="col-md-12 mb-4">
                    <span class="input-group-text">Edit Comment</span>
                    <textarea rows="6" cols="30"
                    type="text"
                    class="form-control"
                    v-model="form.comment"
                    placeholder="Type Comment here ..."
                    name="comment"
                    :class="{ 'is-invalid': form.errors.has('comment') }"
                    required
                    />
                </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Comment Type</span>
                    </div>
                    <select class="form-control custom-select"
                    name="type"
                    v-model="form.type"
                    required
                    :class="{ 'is-invalid': form.errors.has('type') }"
                    >
                        <option value="">--Select Type--</option>
                        <option value="positive">Positive</option>
                        <option value="negative">Negative</option>
                    </select>
                    <has-error :form="form" field="type"></has-error>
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
    props:{
        current_comment:Object,
    },
    data() {
        return {
        loading:false,
        form: new Form(
            this.current_comment,
        ),
        }
    },
    methods:{
        editComment() {
            this.loading = true;
            this.form
                .post("/result/comment/edit")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Comment"]),
                    "Success"
                );
                this.$emit("comment-Edited");
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    "Unable to edit comment",
                    "error"
                );
                // console.log(err)
                });
    },
        closeMe() {
            this.$bvModal.hide("edit-comment");
        },
    }

}
</script>

<style scoped>

</style>