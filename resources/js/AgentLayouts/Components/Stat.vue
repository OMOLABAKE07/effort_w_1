<template>
    <div class="col-md-3">
        <div class="card mb-3 widget-content">
        <div class="widget-content-wrapper">
            <div class="widget-content-left">
            <div class="widget-heading">{{data.status}}</div>
            <div class="widget-subheading">Schools</div>
            </div>
            <div class="widget-content-right">
            <div class="widget-numbers text-success">
                <span>{{data.schools_count}}</span>
            </div>
            </div>
        </div>
        </div>
    </div>
</template>
<script>
export default {
    props :{
        data : {},
        type : String,
    },
    data: function () {
        return {
          
        }
    },
}
</script>
<style scoped>

</style>