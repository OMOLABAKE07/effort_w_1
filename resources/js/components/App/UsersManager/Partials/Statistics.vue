<template>
    <div>
        <div class="row mb-4" style="border-bottom: 1px solid #dddddd !important">
            <div class="col-md-3" v-for="(stat, index) in statistics" :key="index">
                <div class="card mb-3 widget-content">
                    <div class="widget-content-wrapper">
                        <div class="widget-content-left">
                            <div class="widget-heading">{{stat.heading}}</div>
                            <div class="widget-subheading">{{stat.user_type}}</div>
                        </div>
                        <div class="widget-content-right">
                            <div class="widget-numbers text-success">
                                <span>{{stat.value}}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<script>
export default {
    props :{
        statistics: {
            type: Array
        }
    },
    data: function () {
        return {
          
        }
    },
}
</script>
<style scoped>

</style>