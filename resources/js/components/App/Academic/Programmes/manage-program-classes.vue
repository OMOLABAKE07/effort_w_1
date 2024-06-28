<template>
  <div>
    <VueElementLoading :active="MPCLoading" spinner="line-scale" color="var(--primary)" />
      <div class="row">
        <div class="col-sm-12">
            <div class="main-card card shadow">

                <div class="card-header">
                    <i class="header-icon pe-7s-config icon-gradient bg-plum-plate"></i>Manage Classes in {{currentprog.prog_name}} &nbsp;
                    <b-badge href="#" variant="primary" :id="subschid + 'schTwoClassManage'" pill><i class="fa fa-question" aria-hidden="true"></i></b-badge>
                        <b-popover :target="subschid+'schTwoClassManage'"
                                :placement="'right'"
                                title="Manage Classes"
                                triggers="hover focus"
                                :content="'Here, you can add/delete existing class in programme manager.'">
                        </b-popover>                    
                </div>

                <div class="card-body">
                
                    <div>              
                    <div class="card-body">
                        <div class="row">

                            <div class="col-md-12 mb-5">
                                <div>
                                    <b-form-group label="List of classes">
                                    <b-form-tags v-model="value" no-outer-focus class="mb-2">
                                        <template v-slot="{ tags, disabled, addTag, removeTag }">
                                        <ul v-if="tags.length > 0" class="list-inline d-inline-block mb-2">
                                            <li v-for="tag in tags" :key="tag" class="list-inline-item">
                                            <b-form-tag
                                                @remove="removeTag(tag)"
                                                :title="tag"
                                                :disabled="disabled"
                                                variant="primary"
                                            >{{ tag.split(",")[0] }}</b-form-tag>
                                            </li>
                                        </ul>

                                        <b-dropdown size="sm" variant="outline-secondary" block menu-class="w-100">
                                            <template v-slot:button-content>
                                                 Select Class
                                            </template>                                            
                                            <b-dropdown-item-button
                                            v-for="option in availableOptions"
                                            :key="option"
                                            @click="onOptionClick({ option, addTag })"
                                            >
                                            {{ option.split(",")[0] }}
                                            </b-dropdown-item-button>
                                            <b-dropdown-text v-if="availableOptions.length === 0">
                                                No Record
                                            </b-dropdown-text>
                                        </b-dropdown>
                                        </template>
                                    </b-form-tags>
                                    </b-form-group>
                                </div>
                                <b-button variant="primary" type="submit" class="float-right" @click="saveClass()">Add</b-button>
                            </div>                               

                            <div class="col-md-12 mb-1" v-if="prog_classes.length > 0">
                                 <table class="table table-sm table-striped table-bordered table-hover">
                                    <thead>
                                    <tr>
                                        <th width="5%">#</th>
                                        <th width="40%">Name</th>                                       
                                        <th width="5%">Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="(prcl, index) in prog_classes" :key="prcl.id">
                                        <td>{{index + 1}}</td>
                                        <td>{{prcl.class_name}}</td>
                                        <td>
                                            <button @click="removeCls(prcl.id)" :ref="prcl.id+'del'" class="border-0 btn-transition btn btn-outline-danger">
                                                <font-awesome-icon icon="trash-alt"/>
                                            </button>
                                            <button @click="removeCls(prcl.id)" :ref="prcl.id+'load'" class="border-0 hide btn-transition btn btn-outline-danger">
                                                <i class="fa fa-spinner fa-spin"></i>
                                            </button>
                                        </td>                                        
                                    </tr>
                                    </tbody>
                                </table>                         
                            </div> 
                            <div class="col-md-12 mb-1" v-else>
                                 <p class="alert alert-warning">No class attached to programme</p>                        
                            </div>                                                     

                        </div>
                    </div>                     
                    </div>


                </div>

            </div>                 
        </div>               
      </div>
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
import { faTh } from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

library.add(faTh);
export default {
  components: {
    "font-awesome-icon": FontAwesomeIcon,
    VueElementLoading,
  },
  props: {
    my_modal: Object,
    currentprog: {},
    subschid: '',
  },
  data: function () {
    return {
        MPCLoading: false,
        divisions: {},
        prog_classes: {},
        classes: [],
        search: '',
        value: [],
    };
  },

  methods: {
    closeMe() {
      this.my_modal.hide("manage-program-class-m");
    },
    getClasses(){
    this.MCLLoading = true;
    axios
        .get(this.$route("academics.subschool.classes.without.program", this.currentprog.id))
        .then((res) => {
            this.classes = res.data;           
        })
        .catch((err) => {
            swal("Error", this.getMessage('failedMessage'), "error");
        })
        .finally(() => {
            this.MCLLoading = false;
        });
    },
    getClassesProgram() {
      this.MPCLoading = true;
      axios
        .get(this.$route("academics.subschool.program.classes", this.currentprog.id))
        .then((res) => {
            this.MPCLoading = false;
            this.prog_classes = res.data
        })
        .catch((err) => {
          swal("Error", this.getMessage("failedMessage"), "error");
          this.MPCLoading = false;
        })        
    }, 
    onOptionClick({ option, addTag }) {
        addTag(option)
    },

    saveClass(){
        this.MPCLoading = true;
            axios({
                method: 'post',
                url: this.$route("academics.subschool.program.class.update", this.currentprog.id),
                data: this.value           
                })            
                .then(({ data }) => {
                    this.reloadData()
                    toastr["success"](this.getMessage('SuccessMessage'), "Success");
                    this.MPCLoading = false;
                    this.value = []
                })
                .catch((err) => {
                    this.MPCLoading = false; 
                    swal("Error", err.response.data.error, "error");                               
                }) 

    },
    removeCls(id){
        this.$refs[id + 'del'][0].classList.add("hide");
        this.$refs[id + 'load'][0].classList.remove("hide");
        axios({
            method: 'post',
            url: this.$route("academics.subschool.program.class.remove", this.currentprog.id),
            data: {id : id}          
            })            
            .then(({ data }) => {
                this.reloadData()
                toastr["success"](this.getMessage('SuccessMessage'), "Success");
            })
            .catch((err) => {
                this.$refs[id + 'del'][0].classList.remove("hide");
                this.$refs[id + 'load'][0].classList.hide("hide"); 
                swal("Error", err.response.data.error, "error");                                              
            }) 
    },
    reloadData(){
        this.getClassesProgram()
        this.getClasses()
    }
  },
   computed: {
      availableOptions() {
        // Filter out already selected options

        var clss = []
        if(this.classes != []){
            this.classes.filter((cl) => {                                
                clss.push(cl.class_name+ ',' +cl.id)
            }); 
        if(clss != []){
            return clss.filter(opt => this.value.indexOf(opt) === -1) 
        }
        } 

      },
    },
  mounted() {
      this.getClassesProgram()
      this.getClasses()
  },
};
</script>

<style scoped>
</style>