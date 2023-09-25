<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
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
                      <td>{{participant.participantId}}</td>
                      <td>{{participant.fullname}}</td>
                      <td>{{roundToTwo(participant.allCa)}}</td>
                      <td>{{roundToTwo(participant.examScore)}}</td>
                      <td>{{participant.score}}</td>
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
    currentDistribution: Object,
    currentCummulative: Object,
    resultData: Array,
    my_modal: Object
},
components :{
    VueElementLoading,
},
data(){
    return {
        regLoading:false,
        participants: {}
    }
},
methods : {
    getParticipantDetails(url = false){
        this.regLoading = true;
        let uri = url ? url : this.$route("result.admin.report.analytics.participants");
        axios
            .post(uri, 
                {
                    result_data: this.resultData,
                    distribution: this.currentDistribution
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
            this.regLoading = false;
            })
    }, 
    roundToTwo(num) {    
      return +(Math.round(num + "e+2")  + "e-2");
    },   

     // function to close modal
    closeMe() {
        this.my_modal.hide("show-participants");
    },    

},
mounted () {
    this.getParticipantDetails(); 
}

}
</script>

<style scoped>

</style>