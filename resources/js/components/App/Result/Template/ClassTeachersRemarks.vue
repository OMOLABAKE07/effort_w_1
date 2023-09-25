<template>
  <div>
      <div class="row ">
         <div class="col-md-12">
            <form class=""  @submit.prevent="addClassTeacherRemarks" enctype="multipart/form-data">
                <!-- <label class="sr-only" for="inlineFormInputGroupUsername2"></label> -->
                <!-- <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">Basic Science</div>
                    </div>
                   <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none" v-model="form.basic"></textarea>
                </div> -->

                <!-- <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text" v-for="(r, index) in subjects" :key="r.id">{{r.subject_name}}</div>
                    </div>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none" v-model="form.subjects"></textarea>
                </div> -->

                <div class="row mr-2 ml-2">
                        <table class="table"  style=" margin-bottom:10px;">
                            <thead>
                                <tr v-for="(r, index) in sorted_arr" :key="r.id">
                                    <th width="50%" scope="col">{{r.subject_name}}</th>
                                    <th width="50%" scope="col"  >
                                        <!-- <textarea class="form-control" id="" rows="3" resize="none" v-model="r.teachers_remarks"></textarea> -->
                                        <input type="text" class="form-control" id="exampleFormControlInput1" placeholder="" v-model="form.endTermHeight">

                                    </th>
                                    <th>
                                        <button class="btn btn-success">Save</button>
                                    </th>
                                </tr>
                            </thead>
                        </table>
                    </div>


                <!-- <div class="input-group mb-4 mr-sm-2">
                    <div class="input-group-prepend">
                    <div class="input-group-text">Numeration</div>
                    </div>
                    <textarea class="form-control" id="exampleFormControlTextarea1" rows="3" resize="none" v-model="form.numer"></textarea>
                </div> -->


                
                <!-- <button type="submit" class="btn btn-primary mb-2 d-flex float-right">Save</button> -->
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
    // user_id:Number,
    user_id:{},
    session_term_id:{},
    editBmiComment: {},
    subjects:{}
},
components:{
    VueElementLoading,
},
data(){
    return{
        form: this.editBmiComment,
    loading:false,
    sorted_arr:[],
    }
},

methods:{

        addClassTeacherRemarks() {
            // return console.log(this.sorted_arr);
            this.loading = true;
            let payload = new FormData;
            payload.append("remarks", this.sorted_arr[0].teachers_remarks);
            payload.append("user_id", this.user_id[0].id);
            payload.append("student_reg_id", this.subjects[0].id);
            payload.append("session_term_id", this.session_term_id[0].id);


            console.log(this.sorted_arr[0].teachers_remarks);

            // console.log(this.form.cleanliness);
            

            axios.post('/result/admin/saveSubjectRemarks', payload)

            this.closeMe();
            this.$inertia.reload(this.$route("result.client.reportsheet"))
            
            .then(res => {
            
                if(res.status == 201){
                    toastr.success(res.data.mssg)
                    
                    return;
                }
                toastr.error(res.data.mssg)
            }).finally(() => this.loading = false);
        },

    
    closeMe() {
        this.$bvModal.hide("teachersRemarks");
    },
},
mounted(){
    // this.ResComments();
    // console.log(this.editBmiComment);
    console.log(this.subjects);
    // console.log(this.form);
    this.sorted_arr =  this.subjects.map(item => {
        return {
            id: item.id,
            subject_name: item.subject_name,
            teachers_remarks: ""
        };
    });
    console.log(this.sorted_arr);
}

}
</script>

<style scoped>

</style>