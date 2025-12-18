<template>
  <div class="modal-backdrop fade show"></div>

  <div class="modal fade show d-block" role="dialog">
    <div :class="['modal-dialog', sizeClass, 'modal-dialog-centered']">
      <div class="modal-content">
        <div class="modal-header d-block text-center pb-3 border-bttom">
          <h3 class="modal-title"><slot name="title" /></h3>
          <button class="close position-absolute" style="right:15px; top:15px;" @click="$emit('close')">
            ×
          </button>
        </div>

        <div class="modal-body">
          <slot />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
const props = defineProps({
  size: { type: String, default: "" } // '', 'lg'
});

const sizeClass = computed(() => {
  return props.size === "lg" ? "modal-lg" : "";
});
</script>

<style scoped>
.modal-backdrop {
  position: fixed;
  width: 100%;
  height: 100%;
  background: #00000073;
  top: 0;
  left: 0;
}
</style>
