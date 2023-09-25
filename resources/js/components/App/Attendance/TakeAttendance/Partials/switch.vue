<template>
  <div class="text-center">
    <b-form-group>
      <b-form-radio-group
        id="radio-group-1"
        v-model="selected"
        :options="options"
        name="radio-options"
      ></b-form-radio-group>
    </b-form-group>
  </div>
</template>

<script>
  export default {
    data() {
      return {
        selected: 'morning',
        options: [
          { text: 'Morning', value: 'morning' },
          { text: 'Afternoon', value: 'afternoon' },
        ]
      }
    }
  }
</script>