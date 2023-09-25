<template>
  <div>
      <VueElementLoading
      :active="loading"
      spinner="line-scale"
      color="var(--primary)"
      />
      <form @submit.prevent="resolveDispute">
          <div class="col-md-12 mb-4">
          <div class="input-group">
            <div class="input-group-prepend">
              <span class="input-group-text">Subject</span>
            </div>
            <input
              type="text"
              class="form-control"
              placeholder="Enter email Subject"
              v-model="form.subject"
              name="subject"
              :class="{ 'is-invalid': form.errors.has('subject') }"
              required
            />
            <has-error :form="form" field="subject"></has-error>
          </div>
        </div>
        <div class="col-md-12 mb-4">
              <span class="input-group-text">Compose email</span>
            <textarea rows="10" cols="50"
              type="text"
              class="form-control"
              v-model="form.email"
              placeholder="Type email here ..."
              name="email"
              :class="{ 'is-invalid': form.errors.has('email') }"
              required
            />
        </div>
        
      <div class="d-block text-right card-footer">                
        <button type="submit" class="btn btn-primary btn-sm  float-right" >Send</button>
        <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Cancel</button>
      </div>
      </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import toastr from "toastr";

export default {
    components:{
        VueElementLoading,

    },
    data(){
        return{
            loading:false,
            form:new Form ({
                subject:"",
                email:"",
            }),

        }
    },
    methods:{
        resolveDispute(){
            this.loading = true;
            this.form
                .post("/bursary/payment/resolve")
                .then(({ data }) => {
                this.loading = false;
                toastr["success"](
                    this.getMessage("createSuccess", ["mail"]),
                    "Success"
                );
                this.closeMe();
                })
                .catch((err) => {
                this.loading = false;
                this.$swal(
                    "Error",
                    "mail not sent",
                    "error"
                );
                });

        },
        closeMe() {
            this.$bvModal.hide("resolve-dispute");
        },
    },

}
</script>

<style scoped>

</style>