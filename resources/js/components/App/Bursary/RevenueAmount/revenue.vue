<template>
    <div>
        <VueElementLoading :active="regLoading" spinner="line-scale" color="var(--primary)" />
        <div class="row">
            <!-- <div class="col-12">
                <div class="col-md-12 mb-3 p-4 table-info w-100">
                    <input autocomplete="off" type="text" v-model="query" @keyup="searchSubject"
                        @keyup.enter="searchedSubject" class="form-control input-circle-right"
                        placeholder="Search For Subjects here!!!" />
                    <div class="panel-footer bg-light" v-if="subjects.length" style="position:absolute; z-index:1000;">
                        <ul class="list-group">
                            <li class="list-group-item" id="hover" v-for="subject in subjects" :key="subject.id"
                                @click="getCurrent(subject)">{{ subject.subject_code }} - {{ subject.subject_name }}
                            </li>
                        </ul>
                    </div>
                </div>
            </div> -->
            <div class="col-12">
                <table class="table table-sm table-striped table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Subject</th>
                            <th>Session</th>
                            <th>Term</th>
                            <th>Status</th>
                            <th width="5%">Action</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
        <div class="d-block text-right card-footer mt-4">
            <button type="button" class="mr-2 btn btn-link btn-sm" @click="closeMe">Close</button>
            <button type="button" class="mr-2 btn btn-primary btn-sm">Update</button>
        </div>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";

export default {
    props: {
        student: {},
        my_modal: Object
    },
    components: {
        VueElementLoading,
    },
    data() {
        return {
            regLoading: false,
            registration: {},
            query: "",
            subjects: [],
            session: '',
            term: '',
            user: '',
            deletedSubjects: []
        }
    },
    methods: {
        closeMe() {
            this.my_modal.hide("revenue_list");
        },

    },
    mounted() {

    }

}
</script>

<style scoped></style>