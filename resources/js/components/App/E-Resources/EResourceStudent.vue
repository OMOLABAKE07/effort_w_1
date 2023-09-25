<template>
  <div>
    <div class="main-card mb-4 card">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="card-header">
            <i class="pe-7s-monitor icon-gradient bg-mean-fruit mr-2"></i>E Resources  &nbsp; <b-badge href="#" variant="info" id="eresource" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
            <b-popover :target="'eresource'"
                :placement="'right'"
                title="E Resources"
                triggers="hover focus"
                :content="'Students can view e-resource content'">
            </b-popover>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 mb-2">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Select Term</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.term_id" >
                        <option v-for="t in term" :value="t.id" :key="t.id">{{t.term_name}}</option> 
                    </select>
                    </div>
                </div>

                <div class="col-md-3 mb-2">
                    <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text" v-if="getClassesLoading == true"><i class="fa fa-spinner fa-pulse fa-1x"></i></span>
                        <span class="input-group-text" v-else>Subject</span>
                    </div>
                    <select class="custom-select form-control" v-model="filter.subject_id">
                        <option v-for="(subj,index) in class_subject" :key="index" 
                        :value="subj.subject_id">{{subj.subject_name}}</option>
                    </select>
                    </div>
                </div>
            </div><br>

            <div class="row">
                <div class="col-6 col-md-4 col-xl-3" v-for="(rs,index) in resources" :key="index">
                    <a class="block block-link-pop text-center" href="#">
                        <div class="block-content block-content-full aspect-ratio-16-9 d-flex justify-content-center align-items-center">
                            <div>
                                <iframe v-if="rs.resource_links != null && rs.resource_links != ''" style="width:100%;" 
                                    frameborder="0" allowfullscreen="" :src="rs.resource_links"></iframe>
                                <img v-else :src="'https://res.cloudinary.com/crownbirthltd/image/upload/v1605000468/ehbcsug6o5cbegf3w9ut.png'" style="width:152px">
                            </div>  
                        </div>
                    </a>
                    <div v-if="rs.resource_links != null && rs.resource_links != ''" class="font-w600 mt-3 text-uppercase text-center mb-2">{{rs.week_name}} - {{rs.topic}}</div>
                    <div v-else class="font-w600 mt-3 text-uppercase text-center mb-2">{{rs.week_name}} - No Content Added</div>
                </div><br><br><br>
                
            </div>
        </div>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { library } from "@fortawesome/fontawesome-svg-core";

export default {
components:{
    VueElementLoading,
    "font-awesome-icon": FontAwesomeIcon,
},

data() {
    return {
      loading: false,
      getClassesLoading:false,
      resources:{},
      programmes: {},
      term:[],
      classes:{},
      class_subject:{},
      filter:{
        term_id: '',                
        class_id: '',                    
        subject_id: '',
      },
    }},

methods:{
    //func to get resource
    getResource(filters = null, url = false){
      this.loading = true; 
      let uri = url ? url : this.$route("app.get-student-e-resource")
      axios 
      .post(uri,{filters: filters}) 
      .then((res) => { 
        this.resources = res.data;  
        this.loading = false;  
      }) 
      .catch((err) => { 
        swal("Error", this.getMessage('failedMessage'), "error"); 
        this.loading = false; 
      }) 
      .finally(() => { 
        this.loading = false; 
      }); 
    }, 
    
    //func to get term
    getTerm() {
      axios
      .get(this.$route("app.terms"))
      .then((res) => {
        this.term = res.data.terms;
        this.filter.term_id = res.data.terms[0].id;
      })
      .catch((err) => {
        swal("Error", this.getMessage('failedMessage'), "error");
      })
      .finally(() => {
        this.loading = false;
      });
    },

    //func to get subjects
  getSubject(){
      this.getSubjectLoading = true;
      axios
      .get("/e-resources/student/subject" )
      .then((res) => {
          this.class_subject = res.data;
          this.filter.subject_id = res.data[0].subject_id
          this.filter.class_id = res.data[0].class_id
      })
      .catch((err) => {
        swal("Error", this.getMessage("failedMessage"), "error");
      })
      .finally(() => {
        this.getSubjectLoading = false;
      });
  },
},
watch : {
  'filter.subject_id':function() {
        this.getResource(this.filter);
      },   
  'filter.term_id':function() {
        this.getResource(this.filter);
      },
},
mounted: function() {
    this.getTerm();
    this.getSubject();
}
}
</script>

<style scoped>

</style>