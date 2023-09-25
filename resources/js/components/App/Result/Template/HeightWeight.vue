<template>
  <div>
      <div class="row ">
          <div class="col-md-12">
              <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <form class="" @submit.prevent="addHeightWeight" enctype="multipart/form-data">
                <!-- <label class="sr-only" for="inlineFormInputGroupUsername2"></label> -->
                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">Beginning Of Term Weight (Kg)</div>
                    </div>
                   <!-- <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none"></textarea> -->
                   <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" v-model="form.startTermWeight">
                </div>

                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">End Of Term Weight (Kg)</div>
                    </div>
                    <!-- <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none"></textarea> -->
                   <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" v-model="form.endTermWeight" >

                </div>

                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">Beginning Of Term Height</div>
                    </div>
                    <!-- <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none"></textarea> -->
                   <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" v-model="form.startTermHeight" >
                </div>

                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">End Of Term Height</div>
                    </div>
                    <!-- <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none"></textarea> -->
                   <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" v-model="form.endTermHeight">

                </div>

                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">Cleanliness Rating</div>
                    </div>
                    <!-- <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none"></textarea> -->
                   <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" value= "33333" v-model="form.cleanliness">

                </div>


                <!-- <button type="submit" class="btn btn-warning mb-2 d-flex float-left">Edit</button> -->


                <button type="submit" class="btn btn-primary mb-2 d-flex float-right">Save</button>
                <button type="button" class="btn btn-secondary d-flex float-right mr-3" @click="closeMe" data-dismiss="modal">Close</button>

            </form>
          </div>
      </div>

  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import swal from "sweetalert";
import toastr from "toastr";
import { Inertia } from '@inertiajs/inertia';

export default {
props:{
    registration: Object
},
components:{
    VueElementLoading,
},
data(){
    return{
        form: new Form({
            startTermWeight: this.registration.bmi_params.startTermWeight,
            endTermWeight: this.registration.bmi_params.endTermWeight,
            startTermHeight: this.registration.bmi_params.startTermHeight,
            endTermHeight: this.registration.bmi_params.endTermHeight,
            cleanliness: this.registration.bmi_params.cleanliness,
            st_reg_id: this.registration.regid,
        }),
        loading:false
    }
},

methods:{
    addHeightWeight() {
        this.loading = true;
        this.form.post('/result/admin/bmiparams')
        .then(res => {
            this.$emit("weight-added");
            toastr["success"]("BMI parameters added successfully","Success");
            this.registration.bmi_params = res.data;
            this.$emit('weight-added', this.registration)
            this.closeMe();
        })
            .catch((err) => {
            this.$swal(
                "Error",
                "Unable to save BMI parameters",
                "error"
            );
        })
        .finally(() => this.loading = false);
    },

    closeMe() {
        this.$bvModal.hide("bmi-params");
    },
},
mounted(){

}

}
</script>

<style scoped>

</style>
