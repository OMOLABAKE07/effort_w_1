<template>
   <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-warning w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">OGSERA Class</span>
                        </div>
                        <select class="form-control custom-select" v-model="form.ogseraClassId">
                            <option value="">--Select Class--</option>
                            <option v-for="(cls, i) in classes" :key="i"
                                :value="cls.class_programme_id">
                                {{cls.class_name + " - " + cls.programme_name}}
                            </option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <button :disabled="form.ogseraClassId == ''" type="button" class="mr-2 btn btn-primary btn-sm" @click="syncRegistration">Finish</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
props :{
    my_modal: Object,
    regStudents: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        loading:false,
        classes: {},
        form: {
            ogseraClassId: '',
            regStudents: this.regStudents
        }
    }
},
methods : {
    getOgseraClasses() {
      this.loading = true;
      axios
        .post("https://ogsera.ogunstate.gov.ng/api/edutams/registration/classes", {regData: this.regStudents[0]}, {
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json"
            }
        })
        .then((res) => {
          this.classes = res.data.data;
        })
        .catch((err) => {
          swal("Error", err.response.data.message, "error");
        })
        .finally(() => {
          this.loading = false;
        });
    },
    syncRegistration() {
        this.loading = true;
        axios.post("/ogsera/registration/synchronize", this.form)
            .then((res) => {
                toastr.success('Student registrations synced successfully')
                this.$emit('sync-successful')
                this.closeMe()
            })
            .catch((err) => {
              this.$swal("Error", 
                "An error occured. This might be due to incomplete student data such as Date of birth, LGA of Origin, LGA of birth, gender, or physical challenges", 
            "error");
            })
            .finally(() => {
              this.loading = false
            })
    },
     // function to close modal
    closeMe() {
        this.my_modal.hide("select-class");
    },

},
mounted () {
   this.getOgseraClasses();
},
}
</script>

<style scoped>

</style>
