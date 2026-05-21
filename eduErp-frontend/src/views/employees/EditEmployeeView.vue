<template>
  <EmployeeEdit :id="id" />
</template>
<script setup>
import EmployeeEdit from '@/components/employees/EmployeeEdit.vue';

defineProps({
  id: String,
});
</script>
