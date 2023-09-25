<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="editLiveClass">
          <div class="row mb-3 mt-3">
              
            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Topic</span>
                    </div>
                    <input
                    type="text"
                    class="form-control"
                    placeholder="Enter Topic"
                    v-model="form.topic"
                    name="topic"
                    :class="{ 'is-invalid': form.errors.has('topic') }"
                    required
                    />
                    <has-error :form="form" field="topic"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Set Class Date</span>
                    </div>
                    <input
                    type="date"
                    class="form-control"
                    v-model="form.date"
                    name="date"
                    :class="{ 'is-invalid': form.errors.has('date') }"
                    required
                    />
                    <has-error :form="form" field="date"></has-error>
                </div>
            </div>

            <div class="col-md-12 mb-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                    <span class="input-group-text">Set Class Time</span>
                    </div>
                    <input
                    type="time"
                    class="form-control"
                    v-model="form.time"
                    name="time"
                    :class="{ 'is-invalid': form.errors.has('time') }"
                    required
                    />
                    <has-error :form="form" field="time"></has-error>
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
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import { Inertia } from '@inertiajs/inertia';

export default {
components:{
    VueElementLoading, 
},
props:{
    live:Object,
},
data() {
    return {
    loading:false,
    form: new Form(
        this.live,
    ),
    }
},
methods:{
    editLiveClass(){
        this.loading = true;
        this.form
            .post("/live_class/schedule/edit")
            .then(({ data }) => {
                this.updateStatus();
                this.loading = false;
                toastr["success"](
                    this.getMessage("editSuccess", ["Live Class"]),
                    "Success"
                );
                this.$emit("live-Edited");
                this.closeMe();
                
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    "Unable to edit Live Class",
                    "error"
                );
                });

    },
    //func to update status
        updateStatus(){
          this.loading = true;
        axios
        .get("/live_class/status/update")
        .then((res) => {
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
        },
    closeMe() {
        this.$bvModal.hide("edit-class");
    },
},

}
</script>

<style scoped>

</style>