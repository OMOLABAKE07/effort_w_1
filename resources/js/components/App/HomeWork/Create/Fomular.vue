<template>
  <div>
      <math-field virtual-keyboard-mode="onfocus" ignore-spacebar-in-math-mode="true" id="formulaa" smart-mode="true" style=" font-size: 20px; padding: 20px; border-radius: 8px; border: 1px solid rgba(0, 0, 0, .5);"></math-field> 
  </div>
</template>

<script>
export default {
data() {
  return {
      fomular: '',
  }
},
mounted(){
        this.$cookies.set("current_sub_school", '');
        document.getElementById('formulaa').addEventListener('input',(ev) => { this.$cookies.set("current_sub_school", ev.target.value) });
  }
}
</script>

<style scoped>

</style>