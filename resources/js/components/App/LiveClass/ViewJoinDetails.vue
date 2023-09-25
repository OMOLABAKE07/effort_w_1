<template>
  <div>
      <div> 
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />        
        <div class="col-12">            
            <div class="card-hover-shadow-2x mb-3 card" v-if="live.length > 0">
                <div class="card-body">
                    <!-- <h4><b> {{pageData.sesTerm}} {{pageData.Class}} {{pageData.Payname}} </b></h4> -->
                    <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
                        <thead>
                            <th>#</th>
                            <th width="7%">Student Image</th>
                            <th>Student Name</th>
                            <th>Admission No</th>
                        </thead>
                        <tbody>
                            <tr v-for="(list, index) in live" :key="index">
                                <td>{{index + 1}}</td>
                                <td><div class="img float-left mr-3">
                                        <a :href="list.image" target="_blank">
                                        <img
                                            class="img-fluid rounded-circle"
                                            :src="list.image"
                                            alt="Student Image"
                                        />
                                        </a>
                                    </div>
                                </td>
                                <td>{{list.fname + " " + list.lname + " " + list.mname}}</td>
                                <td>{{list.user_id}}</td>
                            </tr>                     
                        </tbody>
                    </table>
                </div>
            </div>	
            <div class="card mb-3" v-else>
                    <div class="alert alert-info">
                        <h3>NO Student Joined this Class</h3>
                    </div>
            </div>
            <div class="col-md-12">                
                <button  type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Close</button>
            </div> 												        
        </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";

export default {
components:{
    VueElementLoading,
},
data(){
    return{
        loading:false,
    }
},
methods:{
    closeMe() {
            this.$bvModal.hide("view-joined");
        },
},

props:{
    live:Array,
},

mounted(){
    // console.log(this.live)
}
}
</script>

<style scoped>

</style>