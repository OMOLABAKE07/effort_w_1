<template>
  <div>
      <form action="" @submit.prevent="removeStudent">
            <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
            />
            <div class="card">
                <div class="card-body">
                    <div class="alert alert-info text-center">
                        <p>Please type the number you see below into the input field to confirm your decision on "Remove Student from Placed School"</p>
                        <h2 class=""><strong>{{current.text}}</strong></h2>

                    </div>
                    <input @input="checkVal" type="text" placeholder="Type number here"  v-model="randText" class="form-control">
                    <small v-if="status" class="text-danger">Your number is not the same with the generated Number</small>

                </div>
                <div class="card-footer">
                    
                    <div class="div mt-2">
                        <button :disabled="current.text != randText" class="btn btn-danger bn-lg btn-block">REMOVE STUDENT</button>
                    </div>
                </div>
            </div>
        </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    props:['my_modal', 'current', 'schoolcode', 'sessionActive'],
    components:{
        VueElementLoading,
    },
    data(){
        return {
            loading:false,
            randomNum:0,
            randText:'',
            status:false
        }
    },
    methods:{
        checkVal(){
            if(this.randText != this.current.text) {
                this.status=true;
            } else {
                this.status=false;
            }
        },
        removeStudent(){
            let payload = {
                learnerid: this.current.users.student.learner_id,
                pry_sch_id: this.current.school.id,
                session_name: this.sessionActive.name,
                placement_sch_id: this.current.users.student_placement.secondary_school.id,
            }
            this.loading=true;
            axios.post(this.getOgseraUrl(`/api/edutams/placement/remove/${this.schoolcode}`),payload )
            .then(res => {
                toastr.success("Student removed from school successfully")
                this.loading=false;
                payload.action="remove";
                payload.school_name=this.current.users.student_placement.secondary_school.school_name;
                axios.post("/ogsera/placement/log_activity", payload)
                .catch(res => {
                    toastr.error("Unable to log activity");
                        
                })
                setTimeout(() => {
                    location.reload();

                }, 1000)

            }).catch(err => {
                this.loading=false;
                this.$swal("Cancelled","Network error please try again later", "info");

                
            }).finally(() => {
                this.loading=false;

            })
        },
         closeMe(){
            this.my_modal.hide("generate");
        },
    }

}
</script>

<style>

</style>