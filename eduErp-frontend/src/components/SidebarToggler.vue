<template>
  <li class="mb-1">
    <button
      class="btn dropdown-toggle d-inline-flex text-white align-items-center rounded fs-5 collapsed border-0"
      data-bs-toggle="collapse"
      :data-bs-target="'#' + collapseId"
      aria-expanded="false"
    >
      {{ title }}
    </button>
    <div class="collapse" :id="collapseId">
      <ul class="navbar-toggler list-group-flush fw-normal pb-1">
        <li v-for="item in links" :key="item.text">
          <a
            href="#"
            @click.prevent="router.push({ name: item.routeName })"
            class="text-white d-inline-flex text-decoration-none small rounded mt-2"
          >
            {{ item.text }}
          </a>
        </li>
      </ul>
    </div>
  </li>
</template>
<script setup>
import router from '@/router/index.js';

defineProps({
  title: String,
  collapseId: String,
  links: Array,
  routeName: String,
});
</script>
