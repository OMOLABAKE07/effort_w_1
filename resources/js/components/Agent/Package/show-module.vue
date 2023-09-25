<template>
    <div class="main-card card" >
        <VueElementLoading :active="MPCloading" spinner="line-scale" color="var(--primary)" />
        <form @submit.prevent="savePackage" ref="PMForm">
            <div class="card-body">

                <div>
                    <div class="row">
                        <div class="col-md-4 col-6 mb-3" v-for="mod in modules" :key="mod.id">
                            <div class="form-check-inline form-lab">
                                <label class="form-check-label text-capitalize" :for="mod.id">
                                    <input type="checkbox" v-model="mod.ckstatus" :id="mod.id" class="form-check-input" :checked="mod.ckstatus == true ? 'checked' : '' ">
                                        {{mod.mod_name}}
                                </label>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            <div class="d-block text-right card-footer">
                <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
                <button type="submit" class="btn btn-primary btn-sm">Save</button>
            </div>
        </form>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
export default {
    components: {
    VueElementLoading
    },
    props: {
        name: "showmodule",
        modules: {
            type: ''
        },
        my_modal: Object,
        pack: Object,

    },

    data() {
        return {
            MPCloading: false
        }
    },

    methods: {
        closeMe() {
            this.my_modal.hide("show-modules");
        },
        ////////function to pass selected data to the controller
        savePackage(param){
            ///set loading true
            this.MPCloading = true;
            //////set post data
            var postData = this.modules
            let data = new FormData();
            data.append("data", JSON.stringify(postData));

            ///use axios to send post rerquest
            axios({
            method: 'post',
            url: this.$route("agent.package.save_module_package", this.pack.id),
            data: data,
            })
            .then((response) => {
                //handle success
                this.MPCloading = false;
                this.$swal("Success", this.getMessage('SuccessMessage'), "success");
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
                this.MPCloading = false;
                this.$swal("Error", this.getMessage('failedMessage'), "error");
            });

        }
    }
}
</script>


