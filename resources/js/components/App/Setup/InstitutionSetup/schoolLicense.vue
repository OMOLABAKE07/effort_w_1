<template>
    <div>
            <VueElementLoading :active="Loading" spinner="line-scale" color="var(--primary)" />
            <form @submit.prevent="updateLicense" >
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <p class="alert alert-warning">
                                Kindly select your preferred school type and click on the button below to generate the structure of the school.
                                <strong>Please note that this action can only be performed once for the whole process.</strong>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <b-form-select v-model="form.school_licence" name="school_licence" @change="modal_change(form.school_licence)" :options="options" required></b-form-select>
                            <p class="text-danger" v-if="form.errors.has('school_licence')">Select school licence</p>
                            <div class="col-md-12 mt-2">
                                <button type="submit" class="btn btn-primary btn-lg  float-right">Generate School Structure</button>
                            </div>
                        </div>
                    </div>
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
    props: {
    inst:{},
  },
    data:function () {
        return {
            Loading: false,
            form: new Form(
                this.inst,
                this.school_licence,
            ),
            school_licence: 'null',
            options: [],
            structure: '',
            school_structure: [
                { value: '1', text: ' Nursery & Primary School'},
                { value: '2', text: ' Secondary School (JUNIOR)'},
                { value: '3', text: ' Secondary School (SENIOR)'},
                { value: '4', text: ' Secondary School (COMBINED)'},
            ]
        }
    },
    methods:{

        modal_change(school_id){
            this.school_structure.forEach(el => {
                if(el.value == school_id) {
                    this.structure = el.text
                }
                });
        },

        updateLicense(){
            
            this.$swal({
            icon: "warning",
            title: "Are you Sure?",
            html: `Are you sure you want to Generate  <p style="font-weight:bold;"> ${this.structure}</p> structure ?`,
            type: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes Continue!",
            cancelButtonText: "No, Exit!",
            cancelButtonColor: "#d92550",
            showCloseButton: true,
            showLoaderOnConfirm: true,
          }).then((result) => {

            if (result.value) {
                this.Loading = true;
                this.form.post('/app/setup/school-license' )
                .then(({ data }) => {
                    this.Loading = false;
                    toastr["success"]("Updated Successfully", "Update Successful");
                    eventBus.$emit('schLicenseTypeUpdated')
                })
                .catch((err) => {
                    this.Loading = false;
                swal("Error", this.getMessage('failedMessage'), "error");
                })
            } else {
              this.$swal("Cancelled", "Operation Cancelled", "info");
            }

          });
        },

    },
    mounted() {
        if(this.form.sch_name) {
            if (this.inst.sub_schools.length > 0) {
                this.Loading = true;
                this.form.school_licence = this.inst.sub_schools[0].sub_sch_type
                this.Loading = false;
            }  else {
                 this.form.school_licence = ''
            }
        }

        if(this.$page.tenant.school_type == null) {
            this.options = [
                { text: ' -- Choose --', value: 'null' },
                { text: ' Nursery & Primary School ', value: '1' },
                { text: ' Secondary School (JUNIOR) ', value: '2' },
                { text: ' Secondary School (SENIOR) ', value: '3' },
                { text: ' Secondary School (COMBINED) ', value: '4' },
            ]
        } else {
            if(this.$page.tenant.school_type == 1) {
                this.options = [
                    { text: ' -- Choose --', value: 'null' },
                    { text: ' Nursery & Primary School ', value: '1' },
                ]
            }
            if(this.$page.tenant.school_type == 2) {
                this.options = [
                    { text: ' -- Choose --', value: 'null' },
                    { text: ' Secondary School (JUNIOR) ', value: '2' },
                ]
            }
            if(this.$page.tenant.school_type == 3) {
                this.options = [
                    { text: ' -- Choose --', value: 'null' },
                    { text: ' Secondary School (SENIOR) ', value: '3' },
                ]
            }
            if(this.$page.tenant.school_type == 4) {
                this.options = [
                    { text: ' -- Choose --', value: 'null' },
                    { text: ' Secondary School (COMBINED) ', value: '4' },
                ]
            }
        }
  },

}
</script>
