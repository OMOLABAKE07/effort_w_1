<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">From</span>
                        </div>
                        <select class="form-control custom-select" v-model="form.from">
                            <option value="">--Select Term--</option>
                            <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
                                {{ses_term.session.sesname + " - " + ses_term.term.term_name}}
                            </option>
                        </select>
                    </div>
                </div>
            </div> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-warning w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">To</span>
                        </div>
                        <select class="form-control custom-select" v-model="form.to">
                            <option value="">--Select Term--</option>
                            <option v-for="ses_term in sesTermAll" :key="ses_term.id" :value="ses_term.id">
                                {{ses_term.session.sesname + " - " + ses_term.term.term_name}}
                            </option>
                        </select>
                    </div>
                </div>
            </div> 
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <button type="button" class="mr-2 btn btn-primary btn-sm" @click="enrollAll">Enrol</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
props :{
    my_modal: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        regLoading:false,
        sesTermAll: {},
        form: {
            from: '',
            to: ''
        }
    }
},
methods : {
    getAllTerm() {
      this.loading = true;
      axios
        .get("/sessionterm/subschool")
        .then((res) => {
          this.sesTermAll = res.data.data;
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    enrollAll(){
      this.$swal({
        icon: "warning",
        title: "Enrol All Students to Session Term",
        text: "Are you sure you want to perform this operation?",
        type: "warning",
        showCancelButton: true,
        confirmButtonText: "Yes Continue!",
        cancelButtonText: "No, Exit!",
        cancelButtonColor: "#d92550",
        showCloseButton: true,
        showLoaderOnConfirm: true,
      }).then((result) => {
        if (result.value) {
            this.regLoading = true;
          axios
            .post("/registration/enrolAllStudents", this.form)
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.$emit('enrol-success');
              this.closeMe();
            })
            .catch((error) => {
                if(error.response.data.message) {
                    swal("Error", error.response.data.message, "error");
                }
                else {
                  this.$swal("Error", error, "error");
                }
            
              this.regLoading = false;
              this.errored = true;
            });
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");
          this.regLoading = false;
        }
      });
    },
     // function to close modal
    closeMe() {
        this.my_modal.hide("enrol-student");
    },    

},
mounted () {
   this.getAllTerm(); 
},
}
</script>

<style scoped>

</style>