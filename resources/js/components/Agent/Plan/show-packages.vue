<template>
    <div class="main-card card">
        <VueElementLoading :active="PPloading" spinner="line-scale" color="var(--primary)" />
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-4" v-for="pack in packages" :key="pack.id">

                        <input type="checkbox" @click="selectAll(pack)" v-model="pack.ckpstatus" :checked="pack.ckpstatus == true ? 'true' : ''" :id="pack.pac_name"> 
                        <label :for="pack.pac_name"><b>{{pack.pac_name}}</b></label>

                        <div class="mb-4">
                            <div class="ml-3" v-for="mod in pack.modules" :key="mod.id">  

                                <div v-if="mod.parent_id == null">
                                    <input type="checkbox" v-model="mod.ckmstatus" @change="select(pack)" :id="mod.mod_name">
                                    <label :for="mod.mod_name"> {{ mod.mod_name }} </label>
                                </div>
                                      
                                <div v-for="(m) in pack.modules" :key="m.id">  
                                    <div class="ml-4">
                                        <div v-if="m.parent_id == mod.id">
                                            <input type="checkbox" v-model="m.ckmstatus" @change="select(pack)" :id="m.mod_name">
                                            <label :for="m.mod_name"> {{ m.mod_name }} </label>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>


                </div>

            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="button" class="btn btn-primary btn-sm" @click="saveModule(single_pack)">Save</button>
            </div>
    </div>
</template>

<script>
import { Control } from 'leaflet';
import VueElementLoading from "vue-element-loading";

export default {
    components: {
    VueElementLoading
  },

    data: function() {
        return {
            PPloading : false
        }
    },

    props: {
        name: "showpackages",
        single_pack: Number,
        packages: {},
        my_modal: Object
    },

    methods: {
        closeMe() {
            this.my_modal.hide("show-packages");
        },

        selectAll(param) {            
            /////if package is false? mark all 'true' else mark 'false'
            if(param.ckpstatus == false){
                param.ckpstatus = true
                param.modules.forEach(mod=>{
                    mod.ckmstatus = true 
                    mod.mod_name = mod.mod_name + ' '                              
                })
            } else {
                param.ckpstatus = false
                param.modules.forEach(mod=>{
                    mod.ckmstatus = false 
                    mod.mod_name = mod.mod_name + '  '                                   
                })
            }

        },

        select(param) {
            ///////get affected package and set to false
            var name = param.pac_name
            Object.assign(param, {'pac_name': name + '   '}) 
            Object.assign(param, {'ckpstatus': false})                      

            //////assign variable to true on default
            var search = true
           
           //////loop through the modules and check for unchecked module
            param.modules.forEach(mod => {

                    /////////if unchecked module exist assign variable to false
                  if(mod.ckmstatus == false){
                      search = false
                  }  

            })           
         
            ///////if no module is unchecked the package should be checked
            if(search == true){
                Object.assign(param, {'pac_name': name + ' '}) 
                Object.assign(param, {'ckpstatus': true})
            }  

        },  

        ////////function to pass selected data to the controller
        saveModule(param){
            ///set loading true
            this.PPloading = true;
            //////set post data
            var postData = this.packages
            let data = new FormData();
            data.append("data", JSON.stringify(postData));

            ///use axios to send post rerquest
            axios({
            method: 'post',
            url: this.$route("agent.plan.plan_module", param),
            data: data,
            })
            .then((response) => {
                //handle success
                this.PPloading = false;
                this.$swal("Success",  this.getMessage('SuccessMessage'), "success");
                this.$inertia.reload({
                method: "get",
                data: {},
                preserveState: false,
                preserveScroll: false,
                only: []
                });
            })
            .catch((response) => {
                //handle error
                this.PPloading = false;
                this.$swal("Error",  this.getMessage('failedMessage'), "error");
            });

        }

    }
}
</script>
<style scoped>

</style>


