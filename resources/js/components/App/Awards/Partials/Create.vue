<template>
  <div class="main-card card">
      <VueElementLoading
        :active="loading"
        spinner="line-scale"
        color="var(--primary)"
        />
     <form @submit.prevent="save" enctype="multipart/form-data">
      <div class="card-body">
          <div class="row">
            <div class="col-12 alert alert-danger" v-if="duplicateEntries.length">
                <h5>The listed {{duplicateEntries.length > 1 ?  'schools' : 'school'}} {{duplicateEntries.length > 1 ?  'have' : 'has'}} already been {{ statusCode ==405 ?'attached' :'selected'}} {{statusCode==405 ? 'to' + current.school_name : ''}}</h5>
                <ul class="ul">
                    <li v-for="(d,i) in duplicateEntries" :key="i">
                        {{d.school_name}}
                    </li>
                </ul>
            </div>
            <div class="col-12 mb-3" v-for="(l,i) in (5 - Number(current.secondary_schools.length))" :key="i">
                <div class="input-group">
                        <div class="input-group-append">
                        <div class="input-group-text">
                            Secondary School {{i+1}}
                        </div>
                        </div>
                        <select 
                        :required="i ==0" 
                        name="" 
                        class="form-control custom-select input-select" 
                        :id="(i+1 == 1 ?'one' :((i +1 == 2) ? 'two':(i +1 == 3) ? 'three': (i +1 == 4) ? 'four' : 'five'))" 
                        v-model="form[dynamicKeys[i]]">
                            <option value="">select</option>

                            <option v-for="(dt,i) in sec_school" :value="dt.id" :key="i" >
                                {{dt.school_name}}
                            </option>
                        </select>
                </div>

            </div>
        
           
          </div>
      </div>
      <div class="d-block text-right card-footer">
        <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
        <button  type="submit" class="btn btn-primary btn-sm" >Create</button>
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
    props:['current', 'my_modal', 'sec_schools'],
    data(){
        return {
            loading:false,
            form:{
                sch1:'',
                sch2:'',
                sch3:'',
                sch4:'',
                sch5:'',
            },
            secSchools:[],
            duplicateEntries:[],
            dynamicKeys:[],
            statusCode:405,
            sec_school:[]
        }
    },
    
    methods:{
        closeMe(){
            this.my_modal.hide("add");
        },
        save(){
            let sec_schools_ids=[];
            this.loading=true;
            if(this.form.sch1 != "") {
               sec_schools_ids.push(Number(this.form.sch1))
            } 
             if(this.form.sch2 != "") {
                sec_schools_ids.push(Number(this.form.sch2))
            
            } 
             if(this.form.sch3 != ""){
                sec_schools_ids.push(Number(this.form.sch3))

            }
             if(this.form.sch4 != ""){
                sec_schools_ids.push(Number(this.form.sch4))
                
            }
            
            if(this.form.sch5 != ""){
                sec_schools_ids.push(Number(this.form.sch5))
                
            }

            if(!sec_schools_ids.length) {
                return toastr.error("You need to select at least one school")
            }
            let payload={
                pry_id: this.current.id,
                sec_schools_ids
            }
            axios.post(this.route("placements.admin.create"),payload )
            .then(res => {
                this.$emit("created");
                this.closeMe();
                toastr.success("Added successfully")
                this.loading=false;

            }).catch(err => {
                this.loading=false;

                if(err.response.status == 400) {
                    err.response.data.forEach(element => {
                        this.duplicateEntries.push(this.sec_school.find(el => el.id == element));
                    });
                    this.statusCode=400;
                }
                 if(err.response.status == 405) {
                    this.duplicateEntries = err.response.data
                    toastr.error("Duplicate entry detected")
                }
            }).finally(() => {
                this.loading=false;

            })
            
        },
        
        
    },

    mounted(){
        for (let i = 1; i <= 5; i++) {
            this.dynamicKeys.push('sch' + Number(i));
        }
        this.sec_school= this.sec_schools.filter(el => el.lga.id == this.current.lga.id);


    }
    
}
</script>

<style>

</style>