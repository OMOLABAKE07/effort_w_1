<template>
    <div>
        <VueElementLoading
            :active="loading"
            spinner="line-scale"
            color="var(--primary)"
        />
        <b-card class="mb-3 nav-justified" no-body>
            <b-tabs card>
                <b-tab v-for="(doc, index) in dataDoc" :key="index">
                    <template #title>
                        Video {{ Number(index + 1) }} &nbsp;
                        <b-badge
                            size="xs"
                            variant="danger"
                            @click="deleteContent(index)"
                            v-if="userHasPermission('recorded.manage.content')"
                            >Delete</b-badge
                        >
                    </template>
                    <div v-if="doc.includes('youtu')">
                        <iframe
                            width="100%"
                            height="600px"
                            frameborder="0"
                            allowfullscreen
                            :src="doc"
                        >
                        </iframe>
                    </div>
                    <div v-else>
                        <video width="100%" height="100%" controls>
                            <source :src="doc" type="video/mp4" />
                        </video>
                    </div>
                </b-tab>
            </b-tabs>
        </b-card>
    </div>
</template>

<script>
import VueElementLoading from "vue-element-loading";
import toastr from "toastr";
export default {
    components: {
        VueElementLoading,
    },
    props: {
        docs: Array,
        teacherID: String,
        lsID: Number,
    },
    data() {
        return {
            loading: false,
            dataDoc: [],
        };
    },
    methods: {
        deleteContent(index) {
            this.$swal({
                icon: "warning",
                title: "Delet Content",
                text: "Are you sure you want to perform this operation?",
                type: "warning",
                showCancelButton: true,
                confirmButtonText: "Yes Continue!",
                cancelButtonText: "No, Exit!",
                cancelButtonColor: "#d92550",
                showCloseButton: true,
                showLoaderOnConfirm: true,
            }).then((result) => {
                if (result.value) {
                    this.loading = true;
                    axios
                        .post("/recorded/content/delete", {
                            index: index,
                            lsid: this.lsID,
                            type: "video",
                        })
                        .then((data) => {
                            toastr["success"](
                                this.getMessage("SuccessMessage"),
                                "Success"
                            );
                            this.$inertia.reload({
                                method: "get",
                                data: {},
                                preserveState: false,
                                preserveScroll: false,
                                only: [],
                            });
                        })
                        .catch((error) => {
                            this.$swal(
                                "Error",
                                error.response.data.message,
                                "error"
                            );
                            this.loading = false;
                        });
                } else {
                    this.$swal("Cancelled", "Operation Cancelled", "info");
                }
            });
        },
    },
    mounted() {
        this.docs.forEach((e) => {
            if (e.includes("youtu")) {
                e = e.replace("watch?v=", "embed/");
            }
            this.dataDoc.push(e);
        });
    },
};
</script>
