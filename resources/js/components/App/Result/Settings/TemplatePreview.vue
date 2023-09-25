<template>
  <div>
      <div class="container">
        <img :src="image" alt="preview" style="width:1050px;">
      </div>
    <div class="col-md-12 d-block card-footer">                
        <button type="button" class="mr-2 btn btn-link btn-sm  float-right" @click="closeMe">Close</button>
    </div> 
  </div>
</template>

<script>
export default {
props:{
    image:String,
},
methods:{
    closeMe() {
        this.$bvModal.hide("preview");
    },
},
}
</script>

<style scoped>

</style>