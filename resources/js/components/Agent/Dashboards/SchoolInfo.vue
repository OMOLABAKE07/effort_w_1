<template>
  <div>
      <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)"/>
              <div class="row mb-4 mt-3">
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessionId" @change="reload()">
                                <option value="">-- Select Session --</option>
                                <option v-for="ses in sessions" :key="ses.id" :value="ses.id">{{ses.sesname}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.termId" @change="reload()">
                                <option value="">-- Select Term -- </option>
                                <option v-for="ter in terms" :key="ter.id" :value="ter.id">{{ter.term_name}}</option>
                            </select>
                        </div>
                    </div>
                </div>
                
               <div class="row">
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Active Schools</span>
                                  <span class="widget-numbers text-dark">{{schools.school | toNumber}}</span>
                                </div>
                               <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(schools.primary > 0) ? schools.primary : 0}}</span></span><br>
                                  <span>Junior. Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(schools.juniorSecondary > 0) ? schools.juniorSecondary : 0}}</span></span><br>
                                  <span>Senior. Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(schools.seniorSecondary > 0) ? schools.seniorSecondary : 0}}</span></span><br>
                                  <span>Combined Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{(schools.combined > 0) ? schools.combined : 0}}</span></span>  
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Students</span>
                                  <span class="widget-numbers text-dark">{{student.all | toNumber}}</span>
                                  <!-- <span class="widget-numbers">190,700,000</span> -->
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black;">
                                  <span>Pre-primary Sch - <span class="ml-1 text-right text-danger" style="font-weight:500;  font-size: 16px"><inertia-link href="">{{student.CRE + student.KG + student.NUR}}</inertia-link></span></span><br>
                                  <span>Primary Sch     - <span class="ml-1 text-right text-danger" style="font-weight:500;  font-size: 16px"><inertia-link href="">{{student.PRY}}</inertia-link></span></span> <br>  
                                  <span>Junior Sec      - <span class="ml-1 text-right text-danger" style="font-weight:500;  font-size: 16px"><inertia-link href="">{{student.JSS}}</inertia-link></span></span><br>
                                  <span>Senior Sec      - <span class="ml-1 text-right text-danger" style="font-weight:500;  font-size: 16px"><inertia-link href="">{{student.SSS}}</inertia-link></span></span><br>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Teachers</span>
                                  <span class="widget-numbers text-dark">{{teachers.all | toNumber}}</span>
                                </div>
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Pre-primary Sch - <span class="ml-3 text-right text-danger" style=" font-weight:500; font-size: 16px">{{teachers.CRE + teachers.KG + teachers.NUR}}</span></span><br>
                                  <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{teachers.PRY}}</span></span><br>
                                  <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{teachers.JSS}}</span></span><br>
                                  <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{teachers.SSS}}</span></span>  
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">  
                              <div class="widget-title">
                                <span class="text-primary">Admins</span>
                                <span class="widget-numbers text-dark">{{admin.all | toNumber}}</span>
                              </div>
                              <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                <span>Pre-primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500; font-size: 16px">{{admin.CRE + admin.KG + admin.NUR}}</span></span><br>
                                <span>Primary Sch - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{admin.PRY}}</span></span><br>
                                <span>Junior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{admin.JSS}}</span></span><br>
                                <span>Senior Sec - <span class="ml-3 text-right text-danger" style="font-weight:500;  font-size: 16px">{{admin.SSS}}</span></span>  
                              </div>  
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Parents</span>
                                  <span class="widget-numbers text-dark">{{parent.all | toNumber}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                  <span>Pre-primary Sch - <span class="ml-1 text-right  text-danger" style="font-weight:500;  font-size: 16px">{{parent.CRE + parent.KG + parent.NUR}}</span></span><br>
                                  <span>Primary Sch     - <span class="ml-1 text-right  text-danger" style="font-weight:500;  font-size: 16px">{{parent.PRY}}</span></span> <br>  
                                  <span>Junior Sec      - <span class="ml-1 text-right  text-danger" style="font-weight:500;  font-size: 16px">{{parent.JSS}}</span></span><br>
                                  <span>Senior Sec      - <span class="ml-1 text-right  text-danger" style="font-weight:500;  font-size: 16px">{{parent.SSS}}</span></span><br>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
                 <div class="col-md-4">
                    <div class="card mb-3 widget-chart widget-chart2 text-left">
                        <div class="widget-chart-content">
                            <div class="widget-chart-flex">
                                <div class="widget-title">
                                  <span class="text-primary">Login Users (Today)</span>
                                  <span class="widget-numbers text-dark">{{loggedIn.total | toNumber}}</span>
                                </div> 
                                <div class="widget-subtitle opacity-7 pl-3" style="border-left: 1px solid black">
                                     <span>Teachers - 
                                       <inertia-link :href="$route('agent.logged-in-users')" method="get" :data="{user_type: 'teacher'}">
                                         <span class="ml-3 text-right text-danger" style="font-weight:500; font-size: 16px">{{loggedIn.teacher}}</span> 
                                      </inertia-link>
                                    </span>
                                   <br>
                                    <span>Admin - 
                                       <inertia-link :href="$route('agent.logged-in-users')" method="get" :data="{user_type: 'admin'}">
                                         <span class="ml-3 text-right text-danger" style="font-weight:500; font-size: 16px">{{loggedIn.admin}}</span> 
                                      </inertia-link>
                                    </span>
                                    <br>
                                     <span>Parents - 
                                       <inertia-link :href="$route('agent.logged-in-users')" method="get" :data="{user_type: 'parent'}">
                                         <span class="ml-3 text-right text-danger" style="font-weight:500; font-size: 16px">{{loggedIn.guardian}}</span> 
                                      </inertia-link>
                                    </span>
                                   <br>
                                    <span>Students - 
                                       <inertia-link :href="$route('agent.logged-in-users')" method="get" :data="{user_type: 'student'}">
                                         <span class="ml-3 text-right text-danger" style="font-weight:500; font-size: 16px">{{loggedIn.student}}</span> 
                                      </inertia-link>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                 </div>
              </div>
  </div>
</template>

<script>
 import VueElementLoading from 'vue-element-loading'
import {library} from '@fortawesome/fontawesome-svg-core'

    import {
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    } from '@fortawesome/free-solid-svg-icons'
    import {FontAwesomeIcon} from '@fortawesome/vue-fontawesome'

    library.add(
        faTrashAlt,
        faAngleDown,
        faAngleUp,
        faDotCircle,
        faArrowLeft,
    );
export default {
components : {
        VueElementLoading,
        'font-awesome-icon': FontAwesomeIcon,
},
props : {
      sessions:{},
      terms:{},
    },
data () {
        return {
            filter: {
              sessionId: '',
              termId: ''
            },
           schools:{},
           staff:{},
           student:{},
           parent:{},
           teachers:{},
           admin:{},
           loggedIn:{},
           loading:false
        }
    },
     filters: {
      toNumber(value) {
        return Number(value).toLocaleString();
      },
    },
    methods : {
      async getSchool(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.school-information");
        await axios.post(uri, { filters: filters})
        .then(res=>{
           this.schools = res.data;
           this.loading = false;

        }).catch(err=>{
            this.loading = false;
        })
      },
      async getStaff(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.staff-information");
        await axios.post(uri, { filters: filters})
        .then(res=>{
         this.teachers = res.data.teachers;
         this.admin =res.data.administrators;
         this.loading = false;
        }).catch(err=>{
            this.loading = false;
        })
      },
      async getStudent(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.student-information");
        await axios.post(uri, { filters: filters})
        .then(res=>{
         this.student = res.data.students;
          this.loading = false;
        }).catch(err=>{
            this.loading = false;
        })
      },
      async getParent(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.parent-information");
        await axios.post(uri, { filters: filters})
        .then(res=>{
         this.parent = res.data.parents;
         this.loading = false;
        }).catch(err=>{
           this.loading = false;
        })
      },
      async getLogged(filters = null, url = false){
        this.loading = true;
        let uri = url ? url : this.$route("agent.logged-information");
        await axios.post(uri, { filters: filters})
        .then(res=>{
         this.loggedIn = res.data;
          this.loading = false;
        }).catch(err=>{
             this.loading = false;
        })
      },

      reload(){
        this.getSchool(this.filter);
        this.getStaff(this.filter);
        this.getStudent(this.filter);
        this.getParent(this.filter);
        this.getLogged(this.filter);
        // this.$emit('getDistributionData', this.filter)
      }
    },
  created() {
      this.reload()
    },
   beforeCreate(){
      axios
        .get(this.$route('agent.terms'))
        .then((res) => {
            this.filter.termId = res.data[0].id;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });

      axios
        .get(this.$route('agent.get_sessions'))
        .then((res) => {
            this.filter.sessionId = res.data[0].id;
        })
        .catch((err) => {
            // swal("Error", "Unable to fetch active week", "error");
        })
        .finally(() => {
            // this.simpleLoading = false;
        });
    },
    watch: {
       'filter.sessionId':function(){
          this.$emit('sesterm',{'sessionId':this.filter.sessionId, "termId":this.filter.termId} );
      },

      'filter.termId':function(){
          this.$emit('sesterm',{'sessionId':this.filter.sessionId, "termId":this.filter.termId} );
      }
    }
}
</script>

<style scoped>
  .widget-chart {
    text-align: center;
    padding: 1.5rem !important;
    position: relative;
  }
  .widget-chart2 .widget-chart-flex .widget-numbers {
    font-weight: 400 !important;
  }

  .widget-chart2 .widget-chart-flex .widget-title{
    font-size: 1.25rem !important;
  }

  .widget-chart2 .widget-chart-flex .widget-subtitle{
    font-size: 1.0rem !important;
    line-height: 1.75;
  }  

  .widget-chart .widget-numbers {
    font-weight: 700 !important;
    font-size: 2.5rem !important;
    display: block;
    line-height: 1;
    margin: 1rem auto;
  }
</style> 