<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
    <form @submit.prevent="save" enctype="multipart/form-data" >
      <div class="card-body shadow-none">
        <div class="row">
            <div class="col-md-6 mb-2 border-right">
                <div class="card">
                    <div class="card-header">
                        FROM
                    </div>
                    <div class="card-body">
                        <p>{{current.school.school_name}}</p>
                        <div v-if="current.school.cachment_areas.length">
                            <div v-if="Number(quota) > 0 && Number(quota) - Number(totalPlaced) > 0">
                                <div class="table-responsive">
                                    <table  class="table  table-lg table-hover table-striped">
                                        <tbody>
                                            <tr>
                                                <td>Total Quota</td>
                                                <td><span class="badge badge-success text-white">{{quota}}</span></td>
                                                <td>Total Placed</td>
                                                <td><span class="badge badge-info text-white">{{totalPlaced}}</span></td>
                                                <th>Available</th>
                                                <td><span class="badge badge-danger text-white">{{Number(quota) - Number(totalPlaced)}}</span></td>

                                            </tr>
                                        </tbody>
                                    </table>

                                </div>
                                
                            </div>
                            <div v-else-if="Number(quota) > 0 && Number(quota) - Number(totalPlaced) < 1 ">
                                <div class="alert alert-warning ">
                                     <h5>This school has exhausted its quota please contact your ZEO to increase your quota </h5>
                                     <!-- <h5>Omo na!!! Quota dun finish ohh </h5> -->
    
                                </div>
                            </div>
                            <div v-else class="alert alert-warning ">
                                <h5>Placement Quota not set for this session. Please contact your ZEO for activation </h5>
    
                            </div>

                        </div>
                        <div v-else>
                            <div class="alert alert-warning shadow-sm">
                                <p>This school doesnt have any placement school</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <img style="width:100%" class="img-fluid" :src="current.users.image" alt="">
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Student Id</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.users.student.learner_id"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Surname</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.users.lname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">First Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.users.fname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Other Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.users.mname"  disabled/>
                                        </div>
                                    </div>
                                   
                                    

                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Date of birth</span>
                                    </div>
                                    <input type="date" class="form-control" v-model="current.users.dob"  disabled/>
                                </div>

                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select name="" class="form-control " disabled v-model="current.users.sex">
                                    <option value="">--Select Gender--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    </select>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-2">
                <div v-if="Number(quota)> 0 && (Number(quota) - Number(totalPlaced) >0) && current.school.cachment_areas.length" class="card">
                    <div class="card-header ">
                        TO
                    </div>
                    <div class="card-body">
                        <p>{{secSchools.find(item => item.school.id == form.school_placement_id).school.school_name}}</p>

                        <div class="alert alert-danger shadow-sm" v-if="errorMssg !=''">
                            <h4>
                                <small class="text-danger">{{errorMssg}}</small>
                            </h4>
        
                        </div>
                        <div class="row">
                            <div class="col-12 mb-2">
                                <div class="input-group">
                                    <div class="input-group-append">
                                        <div class="input-group-text">
                                            Placement School
                                        </div>
                                    </div>
                                    <select 
                                        name="" 
                                        required
                                        class="form-control custom-select input-select" 
                                        v-model="form.school_placement_id"
                                        id="one"
                                    >
                                        <option value="">select</option>
        
                                        <option v-for="(dt,i) in secSchools" :value="dt.school.id" :key="i" >
                                            {{dt.school.school_name}}
                                        </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div  class='alert alert-info' v-if="form.school_placement_id != null || form.school_placement_id != ''">
                                    <h5>Quota Information for</h5>
                                    <strong> {{secSchoolInfo.school_name}}</strong>
                                    <div class="mt-3">
                                        <div v-if="secQuotaStatus" >
                                            <div>
                                                <table  class="table  table-lg table-hover table-striped">
                                                    <tbody>
                                                        <tr>
                                                            <td>Total Quota</td>
                                                            <td><span class="badge badge-success text-white">{{secQuota.quota}}</span></td>
                                                            <td>Total Placed</td>
                                                            <td><span class="badge badge-info text-white">{{secSchoolInfo.student_placement_secondary_count}}</span></td>
                                                            <th>Available</th>
                                                            <td><span class="badge badge-danger text-white">{{Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count}}</span></td>

                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div v-else>
                                            <h5>No quota found for this school</h5>
                                        </div>
                                        
                                    </div>
                                    <div class="alert alert-danger shadow-sm" v-if="Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count == 0">
                                        <h5>This secondary school has exhausted its placement quota please contact your ZEO to increase  placement quota </h5>

                                    </div>
                                    <button 
                                        type="button" @click="save" 
                                        v-if="(form.school_placement_id != null || form.school_placement_id != '')
                                         &&
                                         secQuotaStatus
                                         &&
                                         (Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count) > 0
                                          " class="btn btn-success btn-lg btn-block">
                                        PLACE TO THIS SCHOOL
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
        </div>  
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
      </div>
    </form>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    components:{
        VueElementLoading,
    },
    props:['current', 'my_modal', 'lgas'],
    data(){
        return {
            loading:false,
            form:{school_placement_id:''},
            loading1:false,
            secSchools:[],
            errorMssg:'',
            quota:0,
            secQuota: {},
            secQuotaStatus:true,
            secSchoolInfo:{student_placement_secondary_count:0},
            sessionActive:{},
            schoolcode:''
        }
    },
    computed:{
        totalPlaced(){
            if(this.current.school.student_placement.length) {
                return this.current.school.student_placement.length

            }
            return 0;
        }
    },
    watch:{
        "form.school_placement_id":{
            handler: function(val) {
                this.cachmentArea(val)
            },
        }
    },
    methods:{
        closeMe(){
            this.my_modal.hide("set-placemet");
        },
        save(){
            this.$swal({
                icon: "info",
                title: "Place  " + this.current.users.lname + ' ' + this.current.users.fname + " to " + this.secSchoolInfo.school_name,
                text: "Are you sure you want to perform this operation?",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
            }).then((result) => {
                if (result.value) {
                    if(!this.form.school_placement_id==null) {
                        return toastr.error("You need to select at least one school")
                    }
                    let payload={
                        learnerid: this.current.users.student.learner_id,
                        primary_school_id: this.current.school.id,
                        session_name: this.sessionActive.name,
                        school_placed: this.form.school_placement_id
                    }
                    this.loading=true;
                    axios.post(this.getOgseraUrl(`/api/edutams/placement/create/${this.schoolcode}`),payload )
                    .then(res => {
                        this.$emit("created");
                        this.closeMe();
                        payload.action="add";
                        payload.school_name=this.secSchoolInfo.school_name;
                        axios.post("/ogsera/placement/log_activity", payload)
                        .catch(res => {
                        toastr.error("Unable to log activity");
                            
                        })
                        toastr.success("Added successfully")
                        this.loading=false;

                    }).catch(err => {
                        this.loading=false;
                        if(err.response.status == 405) {
                            this.$swal("Cancelled",err.response.data , "info");
                            return;

                        }
                        toastr["error"]("Network issue", "success"); 
                    }).finally(() => {
                        this.loading=false;

                    })
                } else {
                 this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
            
            
        }, 
        randomIndex(mn,mx) {
            return Math.random() * (mx-mn) +mn;
        },
        fisherYatesShuffle(arr) {
            let newArr=[];
            for (let i = arr.length -1; i > 0; i--) {
                let j = Math.floor(Math.random() * i)
                let k = arr[i]
                arr[i] = arr[j]
                arr[j] = k
            }
            newArr.push(arr[0])
            if(arr.length >= 3) {
                newArr.push(arr[1], arr[2])
            } else if(arr.length >= 2) {
                newArr.push(arr[1])


            }

            return newArr;
            
        },
        cachmentArea(id){
            this.current.school.cachment_areas.forEach(item =>{
                 if(item.school.id == id){
                    this.continueProcess(item.school);
                           
                 }
            });

            
        },
        continueProcess(val){
            this.secQuota={}
            this.secSchoolInfo=val;
            if(!val.placement_quotas.length) {
                return this.secQuotaStatus=false;
            }

            // Quota for active session term
            let quota = val.placement_quotas.find(el => el.session.session_name == this.sessionActive.name);
            if(!quota) {
               return this.secQuotaStatus=false;
            } 
            this.secQuota=quota;this.secQuotaStatus=true;
        },
        getActiveSession(){
            this.loading = true;
            axios
            .get("/session/active")
            .then((res) => {
                // this.sessionActive= res.data;
                this.loading=false;
               
            })
            .catch((err) => {
                this.$swal("Error", "Error", "error");
                this.loading=false;

            })
            .finally(() => {
                this.loading = false;
            });
        },
        
    },

    mounted(){
        // this.getActiveSession();
        this.sessionActive=JSON.parse(localStorage.getItem("admd"));
        if(this.current.school.cachment_areas.length) {
            this.secSchools =this.fisherYatesShuffle(this.current.school.cachment_areas)
            this.form.school_placement_id = this.secSchools[0].school.id

        }
        this.current.school.placement_quotas.forEach(item => {
            
            if(item.session.session_name == this.sessionActive.name) {
                this.quota=Number(item.quota)

            }
            
        })
        axios
        .get('/dashboard/admin/subSchool')
        .then((res) => {
            this.schoolcode = res.data.school_state_code ?? this.$page.tenant.school_code;
            
        })
       
    }
    
}
</script>

<style>

</style>