<script setup lang="ts">
const {
  visible,
  message,
  type,
  close,
} = useToast()
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>

  <Toast
    :show="visible"
    :message="message"
    :type="type"
    @close="close"
  />
</template>
