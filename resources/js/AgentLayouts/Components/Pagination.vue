<template>
  <nav aria-label="Page navigation example" v-if="showPagination">
    <ul class="pagination">
      <li class="page-item" v-for="(link, key) in links" :key="key" v-bind:class="isActive(link)">
        <a
          href="javascript:void(0);"
          class="page-link primary"
          @click="onEmitEvent(link.url)"
          v-if="link.url"
        >{{ link.label }}</a>
        <a class="page-link" href="#" v-else @click.prevent="handleNoLink">{{ link.label }}</a>
      </li>
    </ul>
  </nav>
</template>

<script>
export default {
  props: {
    links: Array
  },
  computed: {
    showPagination() {
      return true; //this.links.length > 2;
    }
  },
  methods: {
    isActive(link) {
      return link.active === true ? "active" : "normal";
    },
    handleNoLink() {
      return false;
    },
    onEmitEvent(l) {
      this.$emit("fetchDataFrom", l);
    }
  }
};
</script>