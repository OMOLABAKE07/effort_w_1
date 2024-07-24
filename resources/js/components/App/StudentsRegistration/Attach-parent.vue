<template>
    <div>
        <VueElementLoading :active="attachLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <div class="col-md-12 mb-3 mt-3 p-4 table-info w-100">
                <input autocomplete="off" type="text" v-model="query" @keyup="searchParent"
                    @keyup.enter="searchedParent" class="form-control input-circle-right"
                    placeholder="Search for Parents..." :disabled="selectedParent.length > 0">
                <div class="panel-footer bg-light" v-if="parents.length" style="position:absolute; z-index:1000;">
                    <ul class="list-group">
                        <li v-for="parent in parents" :key="parent.id" class="list-group-item" id="hover"
                            @click="setCurrParent(parent)">
                            {{ parent.fullname + ' ' + ' - ' + ' ' + '(' + parent.phone + ')' }}
                        </li>
                    </ul>
                </div>
            </div>

            <div v-if="selectedParent.length" class="scroll-area-xs col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="8%">Photo</th>
                            <th>fullname</th>
                            <th width="12%">Phone</th>
                            <th>Email</th>
                            <th width="20%">Address</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(selected, index) in selectedParent" :key="selected.id">
                            <td>
                                {{ index + 1 }}
                            </td>
                            <td>
                                <div class="img mx-2">
                                    <a href="" target="_blank"><img class="img-fluid rounded-circle"
                                            :src="selected.image" alt="Parent Image"></a>
                                </div>
                            </td>
                            <td class="float-left">
                                {{ selected.fullname }}
                            </td>
                            <td>
                                <div>{{ selected.phone }}</div>
                            </td>
                            <td>
                                {{ selected.email == null ? '-' : selected.email }}
                            </td>
                            <td>
                                {{ selected.address == null ? '-' : selected.address }}
                            </td>
                            <td class="text-center">
                                <i class="text-danger fa fa-trash fa-1x" @click="removeParent(index)"
                                    style="cursor:pointer;"></i>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Cancel</button>
            <button :disabled="!selectedParent.length" type="submit" class="btn btn-primary btn-sm"
                @click="saveSelections()">Attach Parent</button>
        </div>
    </div>
</template>

<script>
import toastr from "toastr";
import VuePerfectScrollbar from "vue-perfect-scrollbar";
import VueElementLoading from "vue-element-loading";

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
    props: {
        my_modal: Object,
        student: {}
    },
    components: {
        VuePerfectScrollbar,
        VueElementLoading,
        "font-awesome-icon": FontAwesomeIcon,
    },
    data() {
        return {
            attachLoading: false,          //  variable to show and hide loader
            query: '',                       //  variable to hold text from search field
            parents: {},                     //  variable to hold all parents from the DB
            selectedParent: [],              //  variable to hold selected parents that was gotten through searching
        }
    },
    methods: {
        // function to search students to be added to class (returns 5 at a time)
        searchParent(filters = null, url = false) {
            let uri = url ? url : this.$route("registration.search_parent");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    this.parents = res.data;
                    this.parents.forEach(parent => {
                        if (parent.mname == null) {
                            Object.assign(parent, { fullname: parent.lname + '  ' + parent.fname });
                        } else {
                            Object.assign(parent, { fullname: parent.lname + '  ' + parent.fname + '  ' + parent.mname });
                        }
                    });
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Parent']), "error");
                })
            this.parents = [];
        },

        // function to search single parent to be added to class
        searchedParent(filters = null, url = false) {
            let uri = url ? url : this.$route("registration.searched_parent");
            axios
                .post(uri, { filters: this.query })
                .then((res) => {
                    res.data.forEach(parent => {
                        if (parent.mname == null) {
                            Object.assign(parent, { fullname: parent.lname + '  ' + parent.fname });
                        } else {
                            Object.assign(parent, { fullname: parent.lname + '  ' + parent.fname + '  ' + parent.mname });
                        }
                    });

                    // checks if the parent has been selected already and shows an error alert if true
                    if (res.data[0]) {
                        if (this.selectedParent.length == 0) {
                            this.selectedParent.push(res.data[0]);
                        } else {
                            let valObj = this.selectedParent.filter(function (elem) {
                                if (elem.id == res.data[0].id) return elem.id;
                            });

                            if (valObj.length > 0) {
                                toastr['error']('Parent added already', "error");
                            } else {
                                this.selectedParent.push(res.data[0]);
                            }
                        }
                    }
                    this.query = '';
                    this.parents = [];
                    this.loading = false
                })
                .catch((err) => {
                    toastr['error'](this.getMessage("fetchError", ['Parent']), "error");
                })
        },

        // function to add selected parent to the list to be passed to the server for saving
        setCurrParent(data) {
            if (this.selectedParent.length == 0) {
                this.selectedParent.push(data);
            } else {
                // checks if the parent has been selected already and shows an error alert if true
                let valObj = this.selectedParent.filter(function (elem) {
                    if (elem.id == data.id) return elem.id;
                });

                if (valObj.length > 0) {
                    toastr['error']('Parent added already', "error");
                } else {
                    this.selectedParent.push(data);
                }
            }
            this.parents = [];
            this.query = '';
        },

        // function to remove single parent from the list before sending to the server for storage
        removeParent(id) {
            this.selectedParent.splice(id, 1)
        },

        // function to pass selected parent to the server for saving 
        saveSelections() {
            this.attachLoading = true;
            this.$swal({
                icon: "warning",
                title: "Attach Parent",
                text: "Are you sure the parent you selected belongs to the student?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    axios({
                        method: 'post',
                        url: this.$route("registration.attach_parent"),
                        data: {
                            studentId: this.student.uuid,
                            studentName: this.student.fullname,
                            data: this.selectedParent
                        }
                    })
                        .then((res) => {
                            this.attachLoading = false;
                            toastr["success"](this.getMessage('SuccessMessage'), "Success");
                            this.parents = [];
                            this.$emit('parent-attached', res.data);
                            this.closeMe()
                        })
                        .catch((err) => {
                            swal("Error", this.getMessage('failedMessage'), "error");
                        })
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                    this.attachLoading = false;
                }
            });
        },

        // function to be called on mounting the component
        reloadData() {

        },

        // function to close modal
        closeMe() {
            this.my_modal.hide("attach-parent");
        },

    },

    mounted() {
        console.log(this.student, 87887);
    }
};
</script>

<style scoped>
.img {
    width: 40px;
    height: 40px;
}

.closed-alert {
    display: none !important;
}
</style>
