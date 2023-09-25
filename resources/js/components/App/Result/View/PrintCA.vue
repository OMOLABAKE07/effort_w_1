<template>
  <div>
    <div>
        <PrintHeaderInfo /> 
        <h4 class="text-center mb-5">{{caName}} Score Sheet</h4>
    </div>           
    <div v-if="results.length > 0">            
        <div>
        <table class="table table-sm table-striped table-bordered table-hover table-responsive-sm">
            <thead>
            <tr>
                <th width="3%">#</th>
                <th width="7%">Photo</th>
                <th width="10%">Student Reg</th>
                <th>Student Name</th>
                <th width="12%">{{caName}}</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(res, index) in results" :key="index">
                <td>
                {{index + 1}}
                </td>
                <td>
                <img style="width:40px"
                class="img-fluid rounded-circle"
                :src="res.image"
                alt="Student Image"
                />
                </td>
                <td>
                {{res.user_id}}
                </td>
                <td>
                {{res.fullname }}
                </td>
                <td>
                    {{JSON.parse(res.ca)[caTypeName].entities | entityTotal}}
                </td>
            </tr>
            </tbody>
        </table>
        </div>
    </div>              
  </div>
</template>

<script>
import { library } from "@fortawesome/fontawesome-svg-core";
// import editscore from "../EditResult/EditResult";
import PrintHeaderInfo from '@/components/App/Academic/PrintHeaderInfo'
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
    components: {
        "font-awesome-icon": FontAwesomeIcon,
        // editscore,
        PrintHeaderInfo
    },
    props:{
        id: String,
        results: Array,
        caTypeName: String
    },
    data(){
        return{
            caName:{},
        }
    },
    filters: {
        //total CA
        entityTotal(ent){
            let entity = Object.entries(ent);
            let tot = 0;
            entity.forEach(e => {
            tot = tot  + Number(e[1].score);
            });
            return (tot)?+(Math.round(tot + "e+2")  + "e-2"):'-';
        },
    },
    mounted() {
        let caType = this.results ? JSON.parse(this.results[0].ca): '' ;
        this.caName = caType[this.caTypeName].display_name;
    },

}
</script>