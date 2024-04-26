<template>
    <div class=" row" style="font-size: 12px;">
        <VueElementLoading :active="loading" spinner="line-scale" color="var(--primary)" />
        <div class="col-lg-4 col-6 d-flex align-items-center" style="display: flex;">
            <div class="progress-box">
                <vue-circle :progress="30" :size="50" :reverse="false" line-cap="round" empty-fill="rgba(0, 0, 0, .08)"
                    :animation-start-value="0.0" :start-angle="90" insert-mode="append" :thickness="7"
                    :show-percent="true">
                </vue-circle>
            </div>
            <div class="" style="font-size: 11px; margin-left:5px ;">
                <span style="font-weight: 800;"> Progress for week 1
                </span>
                <div class="">
                    <span style="font-weight: 800;"></span> Contents
                </div>

            </div>
        </div>
        <div class="col-lg-3 col-6">
            <div class="widget-heading ml-4" style="font-weight: 800;">
                Rate Note
            </div>
            <!-- <rate :length="5" :value="4" :readonly="true" class="ratingstyle" /> -->
            <rate :length="5" :value="ratingValue" :ratedesc="['1', '2', '3', '4', '5']" />
            <!-- @rated="testRatedEvent"  -->

        </div>
        <div class="col-lg-3 col-6 " style="line-height: 12px;">
            <div class="mb-1" style="font-weight: 800;">
                Class Interaction
            </div>
            <div class="ml-3">
                <button class="px-2 pt-1" style="border: 1px solid #252424; 
                    font-weight: 800; border-radius: 4px;
                    font-size: 10px !important;
                    box-shadow: 0px 4px 4px rgba(0, 0, 0, 0.2);">
                    <span class=" text-dark"> </span>
                    <h6 style="font-size: 10px; font-weight: 800;" class="p-0">interaction</h6>
                </button>
            </div>

        </div>
        <div class="col-lg-2 col-6 text-center d-flex align-items-center">
            <div class="btn-actions-pane-right">
                <button class="btn btn-sm btn-primary p-1" style="font-size: 15px;" @click="goBack">

                    <i class="fa fa-arrow-left mr-2"></i>Back

                </button>
            </div>

        </div>
    </div>
</template>

<script>
import VueCircle from "vue2-circle-progress";
import Slick from "vue-slick";
import Spinner from "vue-spinkit";
import toastr from "toastr";
import VueElementLoading from "vue-element-loading";

import Trend from "vuetrend";
import rate from "vue-rate";
import "vue-rate/dist/vue-rate.css";
import Vue from "vue";
Vue.use(rate);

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

    },
    components: {

        VueElementLoading,
        VueCircle,
        Slick,
        "font-awesome-icon": FontAwesomeIcon,
        trend: Trend,
        Spinner,
    },
    //   layout: (h, page) => h(Main, [page]),
    data() {
        return {
            loading: false,
            receivedLesson: null,
            schemeOfWorkId: '',
            lessonNoteId: '',
            analytics: [],
            ratingValue: 1,
            Interaction: 0
        };
    },
    metaInfo() {
        return {
            title: "Lesson Notes",
        };
    },
    methods: {
        goBack() {
            window.history.back();
        },
        onBeforeRate(rate) {
            alert(rate, 11)
        },
        // onAfterRate (rate) {
        //   alert(rate, 222)
        // },

        // lessonAnalytics() {
        //     this.loading = false,
        //         axios.post("/digital_class/student_lesson_note/fetch-analytic", { scheme_id: this.schemeOfWorkId })
        //             .then((response) => {
        //                 this.analytics = response.data;
        //             })
        //             .catch((error) => {
        //                 this.loading = false;
        //                 console.error(error);
        //             })
        //             .finally(() => (this.loading = false));
        // },

        testRatedEvent(ratingValue) {
        },

        saveRating(ratingValue) {

            axios.post("/digital_class/student_lesson_note/save-rating", {
                scheme_of_work_id: this.schemeOfWorkId,
                lesson_note_Id: this.lessonNoteId,
                rating_value: ratingValue,
            })
                .then((response) => {
                    toastr.success(response.data.message);
                })
                .catch((error) => {
                    console.error(error);
                    toastr.error('Error saving rating');
                });
        },

        // fetchRating() {
        //     axios.post("/digital_class/student_lesson_note/get-rating", {
        //         scheme_of_work_id: this.schemeOfWorkId,
        //         lesson_note_Id: this.lessonNoteId,
        //     })
        //         .then((response) => {
        //             this.ratingValue = response.data.rating ? response.data.rating.rating_value : 0;
        //         })
        //         .catch((error) => {
        //             console.error(error);
        //         });
        // },

        // classInteraction() {
        //     axios.post("/digital_class/student_lesson_note/get-intereaction", {
        //         lesson_note_Id: this.lessonNoteId,
        //     })
        //         .then((response) => {
        //             this.Interaction = response.data
        //         })
        //         .catch((error) => {
        //             console.error(error);
        //         });
        // }


    },


    created() {

    },
    mounted() {
        // this.schemeOfWorkId = localStorage.getItem('scheme_of_work_id');
        // this.lessonNoteId = localStorage.getItem('lesson_note_Id');
        // this.lessonAnalytics()
        // this.fetchRating();
        // this.classInteraction();
    },

    computed: {


    },

    watch: {},
};
</script>

<style scoped>
.active-bg-color {
    background-color: honeydew !important
}

:deep label {
    font-size: 16px !important;

}

:deep .Rate {
    line-height: 1px !important;

}

:deep .Rate .Rate__view {
    margin-left: 50px !important;
}

:deep .Rate .icon {
    margin: -5px !important;
    width: 20px !important;
    height: 23px !important;
}

@media (max-width: 768px) {

    :deep .Rate .icon {
        margin: -5px !important;
        width: 23px !important;
        height: 26px !important;
    }
}

:deep .ratingstyle .Rate__star {
    padding: -2px !important;
}
</style>