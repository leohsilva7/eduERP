<template>
  <EmployeeEdit :id="id" />
</template>
<script setup>
import EmployeeEdit from '@/components/EmployeeEdit.vue';

defineProps({
  id: String,
});
</script>
