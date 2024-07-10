<template>
  <div>
    <!-- pay history -->
    <div class="main-card mb-3 card shadow"  v-if="userHasPermission('bursary.paycash.admin.new')">
        <div class="card-body">
            <div class="row justify-content-center">
                <div class="col-md-12 mb-3">
                    <AdminNameFilter :componentType="'bursary'"  @payPurpose="getPurpose($event)"
                                        @batchId="getBatchId($event)"  :studentID="studentID"/>
                </div>                               
            </div>
            <div class="card-body" v-if="(purpose == 'admission' && batchId > 0) || (purpose == 'registered')">
                <div v-if="FeeSetting == 'single'">
                    <payinfosingle :studentID="studentID" :payChannel="'cash'" :key="studentID" :purpose="purpose" :batchId="batchId"/>
                </div>
                <div v-if="FeeSetting == 'gross'">
                    <payinfocombined :studentID="studentID" :payChannel="'cash'" :key="studentID" :purpose="purpose" :batchId="batchId"/>
                </div>  
            </div>

        </div>
    </div>
  </div>
</template>

<script>
import payinfosingle from "../PayInfo/PayInfoSingle";
import payinfocombined from "../PayInfo/PayInfoCombined";
import AdminNameFilter from "../AdminFilter2"
import { library } from "@fortawesome/fontawesome-svg-core";
import {
  faTrashAlt,
  faCheck,
  faCalendarAlt,
  faAngleDown,
  faAngleUp,
  faTh,
} from "@fortawesome/free-solid-svg-icons";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";

library.add(faTrashAlt, faCheck, faAngleDown, faAngleUp, faTh, faCalendarAlt);
export default {
    components:{
        "font-awesome-icon": FontAwesomeIcon,
        payinfosingle,
        payinfocombined,
        AdminNameFilter,        
    },
    props:{
        FeeSetting: String,
        studentID: String
    },
    data(){
        return {
            // studentID: '',
            batchId:'',
            purpose:'',
        }
    },
    methods: {
        getPurpose(data){ 
            // console.log(data);
            this.purpose = data;
        },
        getBatchId(data){ 
            // console.log(data);
            this.batchId = data;
        },
        getData(data){ 
            // console.log(data);
            this.studentID = data;
        },
       
    },

    mounted() {
    },

}
</script>

<style scoped>

</style>