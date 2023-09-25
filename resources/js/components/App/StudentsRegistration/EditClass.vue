<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Select Programme</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.programme_id" @change="getClassDesc">
                            <option v-for="program in programmes" :key="program.id" :value="program.id">
                                {{program.prog_name}}
                            </option>
                        </select>
                    </div>
                </div>
            </div> 
            <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                            <span class="input-group-text" v-else>Available Classes</span>
                        </div>
                        <select class="form-control custom-select" v-model="filter.class_description_id">
                            <option v-for="classname in class_descriptions" :key="classname.id" :value="classname.id">
                                {{classname.className}}
                            </option>
                        </select>
                    </div>
                </div>
            </div> 
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <button type="button" class="mr-2 btn btn-primary btn-sm" @click="updateClass">Update</button>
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
        programmes: {},
        class_descriptions:{},
        subschid: this.$cookies.get("current_sub_school"),
        getClassesLoading: false,
        filter: {
           programme_id: '',
           class_description_id: '',
           sess_term_id: this.student.sess_term_id,
           id: this.student.uuid 
        }
    }
},
methods : {
    getAllProgrammes(){
        this.subAllocationLoading = true;
        axios
            .post(this.$route("academics.subschool.programs", this.subschid))
            .then((res) => {
                this.programmes = res.data;         
            })
            .catch((err) => {
                swal("Error", this.getMessage('failedMessage'), "error");
            })
            .finally(() => {
                this.subAllocationLoading = false;
            });
    },

    getClassDesc(filters = null, url = false) {
        this.getClassesLoading = true;
        let uri = url ? url : this.$route("allocation.class_description", this.filter.programme_id);
        axios
            .post(uri, { filters: filters })
            .then((res) => {
            this.class_descriptions = res.data;
            this.class_descriptions.forEach(class_description => {
                Object.assign(class_description, {className: class_description.class_name + '  ' + class_description.arm_name.toUpperCase()})
            });
            })
            .catch((err) => {
            swal("Error", this.getMessage("fetchError", ['Class Description']), "error");
            })
            .finally(() => {
            this.getClassesLoading = false;
            });
    },

    updateClass(){
        this.regLoading = true;
        axios.post("/registration/edit_class", this.filter)
            .then((res) => {
              this.$swal("Success", "Operation Successful", "success");
              this.regLoading = false;
              this.closeMe();
              this.$emit('class-updated', res.data)
              
            })
            .catch((error) => {
              this.$swal("Error", error, "error");
              this.regLoading = false;
              this.errored = true;
            });
    },
     // function to close modal
    closeMe() {
        this.my_modal.hide("edit-class");
    },    

},
mounted () {
    this.getAllProgrammes();
    this.filter.programme_id = this.student.programme_id;
    this.filter.class_description_id = this.student.class_description_id;
},
watch:{
    'filter.programme_id':function(){
        this.getClassDesc();
    }
}
}
</script>

<style scoped>

</style>