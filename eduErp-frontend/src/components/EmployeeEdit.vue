<template>
  <h1>{{ props.id }}</h1>
</template>
<script setup>
const props = defineProps({
  id: String
});
</script>
