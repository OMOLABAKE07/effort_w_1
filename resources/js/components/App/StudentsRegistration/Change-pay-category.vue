<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Change Pay Category</span>
                        </div>
                        <select class="form-control custom-select" v-model="student.pay_cat_id" required>
                            <option value="">--Select Category--</option>
                            <option v-for="(cat, index) in categories" :key="cat.id" 
                                :value="cat.id">
                                {{cat.name}}
                            </option>
                        </select>
                    </div>
                </div>
            </div> 
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <button type="button" class="mr-2 btn btn-primary btn-sm" @click="updateCategory">Update</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
props :{
    student:{},
    my_modal: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        regLoading:false,
        categories: {},
    }
},
methods : {
    //get all categories
    getAllCategories(url = false) {  
      this.regLoading = true;
      this.$emit('loading', this.loading);
      let uri = url ? url : this.$route("registration.paycategory.get");
      axios
        .get(uri)
        .then((res) => {
          this.categories = res.data;
          this.regLoading = false; 
        })
        .catch((err) => {
        //   swal("Error", err.response.data.message, "error");
          this.regLoading = false;
        });
    },

    //  function to update student payment category
    updateCategory(){
        this.regLoading = true;
        axios
            .post(this.$route('registration.update_pay_category'),
                {
                    student: this.student,
                    sessTermId: this.student.sess_term_id,
                    newCategoryId: this.student.pay_cat_id
                }
            )
            .then((res) => {
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
                this.$emit('category-updated', res.data);
                this.closeMe()
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.regLoading = false;
            })
    },

     // function to close modal
    closeMe() {
        this.my_modal.hide("change-pay-cat");
    },    

},
mounted () {
    this.getAllCategories();
}

}
</script>

<style scoped>

</style>