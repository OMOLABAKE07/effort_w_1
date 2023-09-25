<template>
   <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row"> 
            <div class="col-12">
                <table class="table table-bordered">
                  <thead>
                    <tr>
                      <th>Divisions</th>
                      <th>Classes</th>
                      <th>Class Descriptions</th>
                      <th>Total Male</th>
                      <th>Total Female</th>
                    </tr>
                  </thead>
                  <tbody>
                   <tr v-for="(division, index) in distribution" :key="index">
                       <td :rowspan="division.length">{{index}}</td>
                       <td style="padding: 0 !important;">
                            <table class="table">
                                <tr v-for="(classes, index) in division" :key="index" class="bottom-border">
                                    <!-- <td :rowspan="classes | totalDivision()">{{index}}</td> -->
                                    <td :rowspan="classes.length">{{index}}</td>
                                </tr>
                            </table>
                       </td>
                       <td style="padding: 0 !important;">
                            <table class="table">
                                <tr v-for="(classes, index) in division" :key="index">
                                    <td style="padding: 0 !important;">
                                        <table class="table">
                                            <tr v-for="(class_desc, index) in classes" :key="index">
                                                <td :rowspan="classes | totalClasses()">{{index}}</td>
                                            </tr>
                                        </table> 
                                    </td>  
                                </tr>
                            </table>
                       </td>
                       <td>
                            <table class="table">
                                <tr v-for="(classes, index) in division" :key="index">
                                    <td style="padding: 0 !important;">
                                        <table class="table">
                                            <tr v-for="(class_desc, index) in classes" :key="index">
                                                <td :rowspan="classes | totalClasses()">{{class_desc}}</td>
                                            </tr>
                                        </table> 
                                    </td>  
                                </tr>
                            </table>
                       </td>
                       <td>12</td>
                   </tr>
                  </tbody>
                </table>  
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
          <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
          <!-- <button type="button" class="mr-2 btn btn-primary btn-sm" @click="saveSelections">Update</button> -->
        </div>
  </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    props :{
        my_modal: Object
    },
    components :{
        VueElementLoading,
    },
    data(){
        return {
            regLoading:false,
            registration : {},
            query: "",
            distribution: '',
            classDesc: [],
            classes: [],
            counter: -1
        }
    },
    methods : {
        getClassDistribution(filters = null, url = false){
            this.regLoading = true;
            let uri = url ? url : this.$route("registration.class_distribution");
            axios
                .post(uri, { filters: filters })
                .then((res) => {
                    this.distribution = res.data.data;
                    const division = Object.entries(this.distribution)
                    division.forEach(([dist, value]) => {
                        const classes = Object.entries(value);
                        classes.forEach(([cls, value]) => {
                            this.classes.push(cls);
                            const classDesc = Object.entries(value);
                            this.classDesc.push(classDesc);
                        })
                    });
                })
                .catch((err) => {
                    swal("Error", "Unable to fetch class distribution ", "error");
                })
                .finally(() => {
                    this.regLoading = false;
                });
        },
        // function to close modal
        closeMe() {
            this.my_modal.hide("show-class-distribution");
        },    

    },
    filters: {
        totalClasses(classes){
            const class_count = Object.entries(classes);
        },
        totalDivision(division){
            const div = Object.entries(division);
            return div.length;
        }
    },
    mounted () {
        this.getClassDistribution();
    }

}
</script>
<style scoped>
  .table {
      margin-bottom: 0 !important;
  } 
  .bottom-border {
      border-bottom: 1px solid #e9ecef !important;
  } 
</style>