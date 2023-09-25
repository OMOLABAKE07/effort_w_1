<template>
    <div class="main-card card">
    <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
    <form @submit.prevent="total_number_of_days">
        <div class="card-body">
           <!-- <div v-if="errorMsg !== ''" class="mb-3 alert alert-danger shadow-sm">
              <p> {{errorMsg.message}}</p>
              <ul class="mb-0" v-for="(keys, i) in Object.keys(errorMsg.errors)" :key="i">
                <li v-for="(msg,index) in errorMsg.errors[keys]" :key="index">{{msg}}</li>
              </ul>
           </div> -->
            <div class="row">
                <div class=" col-12 alert alert-info"> <strong>Please enter the number of days school is opened this term </strong> </div>
                <div class="col-12">
                    <div class="input-group">
                        <div class="input-group-prepend">
                        <span class="input-group-text">Number of Days</span>
                        </div>
                        <input type="number"  class="form-control" v-model="current.days"  required/>
                    </div>
                    <p></p>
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
    import Main from "@/AppLayouts/Wrappers/baseLayout";
    import VueElementLoading from "vue-element-loading";
    import PageTitle from "@/AppLayouts/Components/PageTitle";
    import VuePerfectScrollbar from "vue-perfect-scrollbar";
    import { library } from "@fortawesome/fontawesome-svg-core";
    import { faTh } from "@fortawesome/free-solid-svg-icons";
    import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
    import Statistics from "@/components/App/UsersManager/Partials/Statistics";
    import toastr from "toastr";
    library.add(faTh);

    export default {
        props: {
            my_modal: Object,
        },
        components: {
            Main,
            PageTitle,
            VuePerfectScrollbar,
            "font-awesome-icon": FontAwesomeIcon,
            VueElementLoading,
            stats: Statistics,
        },
        layout: (h, page) => h(Main, [page]),
        data(){
            return {
                loading: false,
                config:{},
                class_descriptions:{},
                weeks:{},
                classId:'',
                componentKey: 0,
                current:{},
            }
        },
        methods: {
            closeMe() {
                this.my_modal.hide("total-school-open");
            },
            total_number_of_days(){
                this.loading = true;
                let payload={
                    details:this.current.days,
                }
                axios.post(this.$route("app.attendance.setup.days_school_is_active"), payload)
                .then(({ data }) => {
                    this.loading = false;
                    this.$emit('score-created');
                    toastr.success("Successfully Added!!!");
                    this.closeMe();
                })
                .catch((err) => {
                    this.loading = false;
                    
                    if(err.response.data.message.errors) {
                        swal("Error", err.response.data.message, "error");
                    this.errorMsg = err.response.data

                    }
                    else {
                        // swal("Error", this.getMessage("createFailed", ['Phet']), "error");
                    }
                }).finally(() => {
                    this.loading = false;
                });
            },
            get_total_number_of_days(){
                this.loading = true;
                axios
                .get(this.$route("app.attendance.setup.get_days_school"))
                .then((res) => {
                    this.current.days = res.data.data;
                })
                .catch((err) => {
                    this.$swal("Error", "Error", "error");
                })
                .finally(() => {
                    this.loading = false;
                });
            }, 
        },
        mounted(){
            this.get_total_number_of_days()
        }
    }
</script>
<style scoped>
</style>
