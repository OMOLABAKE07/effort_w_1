<template>
  <div>
    <div class="card-body">
        <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />   
            <div class=" card p-4">
                <div class="row">
                    <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Session Term</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.sessionTermID">
                                <option v-for="st in sesterm" :value="st.id" :key="st.id">{{st.session.sesname + " " + st.term.term_name}}</option>
                            </select>
                        </div>
                    </div>
                    <!-- <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">School Division</span>
                            </div>
                            <select class="form-control custom-select" v-model="filter.divisionID" @change="filterchange()">
                                <option v-for="division in divisions" :key="division.id" :value="division.id">
                                    {{division.div_name}}
                                </option>
                            </select>
                        </div>
                    </div> -->
                    <div class="col-12 col-md-4 mb-3">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text">Class</span>
                            </div>
                           <select class="form-control custom-select" v-model="filter.classDescID" @change="getInvoiceRecord()">
                                <option v-for="class_desc in class_descriptions" :key="class_desc.class_description_id" 
                                :value="class_desc.id">{{class_desc.className}}</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-3" v-if="showInvoceButton">
                        <div class="alert alert-info">
                            Kindly Use this button to Generate Latest Invoice Of selected class
                            <button type="button" class="btn btn-warning ml-2 text-white" @click="generateInvoice()">Generate Invoice</button>
                        </div>
                    </div>
                    
                </div>
            </div><br>
    </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr"
export default {
    components:{
        VueElementLoading,
        toastr
    },
    data(){
        return{
            filter: {
                student: '',
                gender: '',
                paynameID: '',
                classID: '',
                classDescID: '',
                sessionTermID: '',
                divisionID: '',
            },
            sesterm: [],
            data: [],
            payNames: [],
            class_descriptions: [],
            divisions: [],
            Loading: false,
            showInvoceButton: false,
        }
    },
    methods:{
        // function to get all session
        getAllSesterm(){
            this.Loading = true;
            axios
            .get(this.$route("bursary.get.all-ses-term"))
            .then(res => {            
                this.sesterm = res.data.sesterm;
                this.filter.sessionTermID = res.data.burActiveSesTerm.value    
                this.$emit('reportFIlter', this.filter)            
            })
            .catch(err => {
                // swal("Error", "Unable to fetch Data ", "error");
            })
            .finally(er => {
                this.Loading = false;
            });
        },
          //get all payment name
        // getPayName(url = false) { 
        //     this.Loading = false;
        //     let uri = url ? url : this.$route("bursary.get.payname.report");
        //     axios
        //         .get(uri)
        //         .then((res) => {
        //         this.Loading = false;
        //         this.payNames = res.data;
        //         this.filter.paynameID = this.payNames[0].id
        //         this.$emit('reportFIlter', this.filter)
        //         })
        //         .catch((err) => {
        //         this.Loading = false;
        //         // swal("Error", this.getMessage("fetchError", ['Payment Name']), "error");
        //         })
        // },
        // function to get all classes
        getClasses(){
            this.Loading = true;
            axios
            .get("/registration/all/classes/")
            .then((res) => {
                this.class_descriptions = res.data;
                this.class_descriptions.forEach(class_description => {
                    Object.assign(class_description, {className: class_description.my_class.my_class.class_name + '  ' + class_description.arm_name.toUpperCase()})
                });
                // this.filter.classDescID = this.class_descriptions[0].id  
                this.$emit('reportFIlter', this.filter)
            })
            .catch((err) => {
            // swal("Error", this.getMessage("failedMessage"), "error");
            })
            .finally(() => {
            this.Loading = false;
            });
        },
         getAllDivisions(){
                this.Loading = true;
                axios
                    .get(this.$route("academics.subschool.divisions", this.$cookies.get("current_sub_school")))
                    .then((res) => {
                        this.divisions = res.data;  
                        this.$emit('reportFIlter', this.filter)       
                    })
                    .catch((err) => {
                        // swal("Error", this.getMessage('failedMessage'), "error");
                    })
                    .finally(() => {
                        this.Loading = false;
                    });
            },
        // function to query DB based on the Student selected
        // filterchange(){
        //     if(this.filter.sessionTermID && this.filter.classDescID){
        //         this.showInvoceButton = true;
        //     }else{
        //         this.showInvoceButton = false;
        //     }
        //     this.$emit('reportFIlter', this.filter)
        // },
        generateInvoice(){
            this.Loading = true;
            this.class_descriptions.forEach(cd => {
                 if (cd.id == this.filter.classDescID) {
                    this.filter.classID = cd.my_class.class_id 
                 }
            });
            axios
                .post("../invoice/generateInvoice", this.filter)
                .then((res) => {
                    this.data = res.data;
                    this.getInvoiceRecord();  
                    toastr.success("Operation Successful!!!")   
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });
        },
        getInvoiceRecord(){
            this.Loading = true;
            this.class_descriptions.forEach(cd => {
                 if (cd.id == this.filter.classDescID) {
                    this.filter.classID = cd.my_class.class_id 
                 }
            });
            axios
                .post("../invoice/getInvoiceRecord", this.filter)
                .then((res) => {
                    this.data = res.data; 
                    this.$emit('resetVariables')       
                    this.$emit('reportFIlterData', res.data)       
                })
                .catch((err) => {
                    // swal("Error", this.getMessage('failedMessage'), "error");
                })
                .finally(() => {
                    this.Loading = false;
                });

                 if(this.filter.sessionTermID && this.filter.classDescID){
                    this.showInvoceButton = true;
                }else{
                    this.showInvoceButton = false;
                }
        }

    },
    mounted(){
        this.getAllSesterm();
        this.getClasses();
        // this.getPayName();        
        this.getAllDivisions();               
    },
    watch:{
        payNames:function() {
            // this.filterchange();
        },
        // 'filter.classDescID':function(){
        //      this.class_descriptions.forEach(cd => {
        //          if (cd.id == this.filter.classDescID) {
        //             this.filter.classID = cd.class_id 
        //          }
        //     });
        // }
    }

}
</script>

<style scoped>

</style>