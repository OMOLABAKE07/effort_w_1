<template>
   <div>
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <div class="scroll-area-lg">
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                  <thead>
                    <tr>
                      <th width="3%">#</th>
                      <th width="7%">Photo</th>
                      <th width="15%">Participant ID</th>
                      <th>Participant Name</th>
                      <th width="12%">CA Score</th>
                      <th width="12%">Exam Score</th>
                      <th>Total</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr v-for="(participant, index) in participants" :key="participant.userId">
                      <td>{{index + 1}}</td>
                      <td>
                        <img style="width:40px"
                        class="img-fluid rounded-circle"
                        :src="participant.image"
                        alt="Student Image"
                      />
                      </td>
                      <td>{{participant.participant_id}}</td>
                      <td>{{participant.fullname}}</td>
                      <td>{{roundToTwo(participant.all_ca)}}</td>
                      <td>{{roundToTwo(participant.exam_score)}}</td>
                      <td>{{participant.totalcore}}</td>
                    </tr>
                  </tbody>
                </table>
                </div>  
            </div> 
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-info" @click="closeMe">Close</button>
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
props :{
   subjName:String,
   gradeIndex:String,
   filter:Object,
    // currentDistribution: Object,
    // currentCummulative: Object,
    // resultData: Array,
    my_modal: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        loading:false,
        participants: {}
    }
},
methods : {
    getParticipantDetails(url = false){
        this.loading = true;
        let uri = url ? url : this.$route("result.admin.summary.get.breakdown");
        axios
            .post(uri, 
                {
                    subjName: this.subjName,
                    gradeIndex: this.gradeIndex,
                    filter: this.filter,
                })
            .then((res) => {
                this.participants = res.data;
                res.data.forEach(student => {
                    if(student.mname == null){
                        Object.assign(student, { fullname: student.lname + '  ' + student.fname   });
                    }     else{
                        Object.assign(student, { fullname: student.lname + '  ' + student.fname + '  ' + student.mname   });
                    }           
                });
            })
            .catch((err) => {
            swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.loading = false;
            })
    }, 
    roundToTwo(num) {    
      return +(Math.round(num + "e+2")  + "e-2");
    },   

     // function to close modal
    closeMe() {
        this.my_modal.hide("summary-breakdown");
    },    

},
mounted () {
  console.log( this.subjName, this.gradeIndex);
    this.getParticipantDetails(); 
}

}
</script>

<style scoped>

</style>