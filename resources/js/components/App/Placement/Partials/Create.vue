<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
    <form @submit.prevent="save" enctype="multipart/form-data" v-if="current.school.cachment_areas.length">
      <div class="card-body shadow-none">
        <div class="row">
            <div class="col-md-6 mb-2 border-right">
                <div class="card">
                    <div class="card-body">
                        <h5>{{current.school.school_name}}</h5>
                        <div v-if="Number(quota) > 0">
                            <p>Total Quota: <strong class="">{{quota}}</strong></p>
                            <p>Total Placed: <strong class="">{{totalPlaced}}</strong></p>
                            <p>Available : <strong class="">{{Number(quota) - Number(totalPlaced)}}</strong></p>
    
                        </div>
                        <div v-else-if="Number(quota) == 0">
                            <div class="alert alert-warning ">
                                 <h5>This school has exhausted its quota </h5>
                                 <!-- <h5>Omo na!!! Quota dun finish ohh </h5> -->

                            </div>
                        </div>
                        <div v-else class="alert alert-warning ">
                            <h5>Quota not set </h5>

                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <img style="width:100%" class="img-fluid" :src="current.user.image" alt="">
                            </div>
                            <div class="col-md-7">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Student Id</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.userid"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Surname</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.lname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">First Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.fname"  disabled/>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">Other Name</span>
                                            </div>
                                            <input type="text" class="form-control" v-model="current.user.mname"  disabled/>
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
                                    <input type="date" class="form-control" v-model="current.user.dob"  disabled/>
                                </div>

                            </div>
                            <div class="col-md-6 mb-2">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Gender</span>
                                    </div>
                                    <select name="" class="form-control custom-select" disabled v-model="current.user.sex">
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
                <div v-if="Number(quota)< 1">
                    <div class="alert alert-danger">
                        <p>PLEASE ATTATCH A QUOTA TO THIS SCHOOL TO CONTINUE </p>
                    </div>
                </div>
                <div v-else-if="Number(quota) - Number(totalPlaced) == 0">
                    <div class="alert alert-danger">
                        <p>THIS SCHOOL HAS EXHAUSTED ITS QUOTA</p>
                    </div>
                </div>
                <div v-else>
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
                            <div class='alert alert-info' v-if="form.school_placement_id != null || form.school_placement_id != ''">
                                <h5>Quota Information for<strong> {{secSchoolInfo.school_name}}</strong></h5>
                                <div v-if="secQuotaStatus">
                                    <p>Total Quota: <strong class="">{{secQuota.quota}}</strong></p>
                                    <p>Total Placed: <strong class="">{{secSchoolInfo.student_placement_secondary_count}}</strong></p>
                                    <p>Available : <strong class="">{{Number(secQuota.quota) - secSchoolInfo.student_placement_secondary_count}}</strong></p>

                                </div>
                                <div v-else>
                                    <h5>No quota found for this school</h5>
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
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <!-- <button  type="submit" class="btn btn-primary btn-sm" >Create</button> -->
      </div>
    </form>
    <div class="card-body" v-else>
        <div class="alert alert-info shadow-sm" el>
            <h4>Cannot find placement for this schools </h4>
        </div>

    </div>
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
            secSchoolInfo:{student_placement_secondary_count:0}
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
            if(!this.form.school_placement_id==null) {
                return toastr.error("You need to select at least one school")
            }
            let payload={
                user_id: this.current.user.id,
                registration_b4_placement: this.current.id,
                primary_school_id: this.current.school.id,
                school_placed: this.form.school_placement_id
            }
            this.loading=true;
            axios.post("placement/client/create",payload )
            .then(res => {
                this.$emit("created");
                this.closeMe();
                toastr.success("Added successfully")
                this.loading=false;

            }).catch(err => {
                this.loading=false;
                if(err.response.status == 405) {
                    toastr.error("Selected Secondary school  has exceeded its quota limit")
                    this.errorMssg="Selected Secondary school  has exceeded its quota limit";
                }
                else if(err.response.status == 400) {
                    toastr.error(err.response.data)
                    this.errorMssg="Quota not set for selected secondary school, please contact your ZEO";
                }
            }).finally(() => {
                this.loading=false;

            })
            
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
            let quota = val.placement_quotas.find(el => el.session_id == this.$page.props.active_session.session_id);
            if(!quota) {
               return this.secQuotaStatus=false;
            } 
            this.secQuota=quota;this.secQuotaStatus=true;
        }
        
    },

    mounted(){
        if(this.current.school.cachment_areas.length) {
            this.secSchools =this.fisherYatesShuffle(this.current.school.cachment_areas)
            this.form.school_placement_id = this.secSchools[0].school.id

        }
        this.current.school.placement_quotas.forEach(item => {
            if(item.session_id == this.$page.props.active_session.session_id) {
                this.quota=Number(item.quota)
                console.log(this.quota)

            }
            
        })
    }
    
}
</script>

<style>

</style>