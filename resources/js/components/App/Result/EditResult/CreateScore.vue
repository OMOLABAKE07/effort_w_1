<template>
    <div class="main-card card">
        <div role="alert" aria-live="polite" aria-atomic="true" class="alert alert-info">
            <i class="pe-7s-info mr-2"/>This result addition will not take effect until approved by the school administrator
        </div>
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <!-- <form> -->
    <div class="card-body">
        <div class="row mb-3">
            <!-- <div v-if="errors.length" class=" alert alert-danger alert-dismissible col-md-12">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <ul>
                    <li v-for="err in errors" :key="err.error">{{err.error}}</li>
                </ul>
            </div> -->
            <div class="col-12 text-center">
                <h4>Step 1</h4>
                <p>Select the result category</p>
            </div>
            <div class="col-md-12 mt-4">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">Category</span>
                    </div>
                    <select class="form-control custom-select" v-model="filtered.category" @change="getType(filter.category)" required>
                        <option value="">--Select category--</option>
                        <option value="ca">CA</option> 
                        <option value="exam">Exam</option>                 
                    </select>    
                </div>                         
            </div>
            <div class="col-md-12 mt-4" v-if="filtered.category == 'ca'">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="input-group-text">CA Type</span>
                    </div>
                    <select class="form-control custom-select" v-model="filtered.type" @change="getEntities(filtered.type)" required>
                        <option value="">--Select Type--</option>
                        <option v-for="(type, index) in caType" :key="type.display_name" 
                            :value="index">
                            {{type.display_name}}
                        </option>
                    </select>
                </div>
            </div>
        </div><hr>
        
        <div v-if="filtered.type != '' && filtered.category == 'ca' ">
            <div class="col-12 text-center">
                <h4>Step 2</h4>
                <p>Edit the score</p>
            </div>
           <div class="input-group mb-3" v-for="(brk, index) in caBreakDown" :key="index">
                <div class="input-group-prepend">
                    <span class="input-group-text">{{brk.display_name}}</span>
                </div>
                <input type="text" class="form-control" v-model="brk.score">   
                <br>
            </div> <br> 
        </div>
        <div v-if="filtered.category == 'exam'">
            <div class="col-12 text-center">
                <h4>Step 2</h4>
                <p>Edit the score</p>
            </div>
           <div class="input-group mb-3">
                <div class="input-group-prepend">
                    <span class="input-group-text">Exam</span>
                </div>
                <input type="text" class="form-control" v-model="filtered.exam_score">   
                <br>
            </div> <br> 
        </div>
        
    </div>
    <div class="d-block text-right card-footer">
    <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
    <button type="button" class="mr-2 btn btn-primary btn-sm" @click="addResult">Submit</button>
    
    </div>
    <!-- </form> -->
  </div>
</template>
<script>
import Main from "@/AgentLayouts/Wrappers/baseLayout";
import PageTitle from "@/AgentLayouts/Components/PageTitle.vue";
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
import swal from "sweetalert";
import { library } from "@fortawesome/fontawesome-svg-core";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import Spinner from "vue-spinkit";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
  faQrcode
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(
  faTrashAlt,
  faCheck,
  faAngleDown,
  faAngleUp,
  faTh,
  faCalendarAlt,
  faQrcode
);

export default {
    props: {
        my_modal: Object,
        student: {},
        filter:{},
    },
    components: {
        PageTitle,
        VuePerfectScrollbar,
        "font-awesome-icon": FontAwesomeIcon,
        Spinner,
        VueElementLoading
    },
    metaInfo() {
        return {
        title: "EDUTAMS - Edit Result"
        };
    },
    data() {
        return {
            loading: false,
            fileName: '',
            fileType:'',
            fileExt: '' ,
            file:'' ,
            errors: {},
            filtered: {
                category: '',
                type: '',
                exam_score:0
            },
            settings: {},
            caType: {},
            caBreakDown: {},
            maxScore: '',
            displayName: '',
            brk:(
                this.caBreakDown
            )
        }
    },
    methods: {
        
        // getType(category){
        //     this.loading = true;
        //     axios
        //     .post(this.$route("result.edit.get.ca_type"), {filter:this.filter})
        //     .then(res =>{
        //         console.log(res.data)
        //     })
        //     // this.caType = JSON.parse(this.result.ca);
        //     this.loading = false;
        // },

    //get ca type
    getType(){
      this.loading = true;
      this.errors = [];
      axios
          .post(this.$route('result.get.student.catype'),{filter:this.filter})
          .then((res) => {
              this.caType = JSON.parse(res.data[0].ca_content);
            //   console.log(this.caType)
          })
          .catch((err) => {
              // swal("Error", this.getMessage("failedMessage"), "error");
          })
          .finally(() => {
              this.loading = false;
          })
        },
        
        getEntities(type){
            if (this.filtered.type) {
                let holder = this.caType;
                this.caBreakDown =holder[type].entities;
                this.displayName = this.caType[type].display_name;
                // console.log(this.caBreakDown);
                // console.log(type);
                // console.log(this.displayName)
            }
        },
        closeMe() {
            this.my_modal.hide("create-score");
        },
        ////////function save result
        addResult() {
            console.log(this.caBreakDown)
            if (this.filtered.category != '') {
                this.loading = true;
                axios
                .post(this.$route('result.create.score'), {result:this.caType, caBreakDown:this.caBreakDown, caType:this.filtered.type, category:this.filtered.category, filter:this.filter, filtered:this.filtered })
                .then(res=>{
                    this.loading = false;
                    this.closeMe();
                })  
            }
        }
    },
    mounted() {
        // console.log(this.student);
        // console.log(this.filter)
    }
}
</script>
<style scoped>

</style>