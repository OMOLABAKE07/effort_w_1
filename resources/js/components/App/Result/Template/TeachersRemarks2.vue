<template>
  <div>
      <div class="row ">
          <div class="col-md-12">
            <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
            <form class="" @submit.prevent="addTeachersRemarks" enctype="multipart/form-data">
                <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">{{student_course_reg.subject.subject_name}}</div>
                    </div>
                   <textarea class="form-control " id="exampleFormControlTextarea1" rows="3" resize="none" v-model="form.result.teacherRemark" required></textarea>
                </div>

                <button @click="deleteTeachersRemarks(form.id)" v-if="form.result.teacherRemark" class="btn btn-warning mb-2 d-flex float-left">Delete</button>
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
    user:{},
    session_term:{},
    editBmiComment: {},
    student_course_reg:{},
},
components:{
    VueElementLoading,
},
data(){
    return{
        form: this.student_course_reg,
        loading:false
    }
},

methods:{

    addTeachersRemarks() {
        this.loading = true;
        let payload = new FormData;
        payload.append("teachersRemarks", this.form.result.teacherRemark);
        payload.append("user_id", this.user.id);
        payload.append("session_term_id", this.session_term.id);
        payload.append("course_reg_id", this.student_course_reg.id);

        axios.post('/result/admin/saveSubjectRemarks', payload)
        .then(res => {
            this.closeMe()
            if(res.status == 201){
                toastr.success(res.data.mssg)
            }
        }).finally(() => this.loading = false);
    },

    closeMe() {
        this.$bvModal.hide("teachers-remarks");
    },

    deleteTeachersRemarks(id){

        console.log(id);
      this.createStaffLoading = true;
      this.$swal({
        icon: "warning",
        title: "Delete Remarks",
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
          axios
            .delete(
              "/result/admin/deleteSubjectRemarks/" +
                id
            )
            .then((res) => {
              this.$swal("Success", "Teacher's remarks deleted successfully", "success");
              this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: [],
              })
            //   this.$emit("TeacherRemarksDeleted");
              ;
            })
            ;
        } else {
          this.$swal("Cancelled", "Operation Cancelled", "info");

        }
      });
    },

},
mounted(){
    if (!this.student_course_reg) {
        this.form.result.teacherRemark ='';
    }
}

}
</script>

<style scoped>

</style>
