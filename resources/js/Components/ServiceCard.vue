<script setup>
const props = defineProps({
  service: Object,
  selected: Number,
});

const emit = defineEmits(['select']);
</script>

<template>
  <div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="p-6">
      <h3 class="text-xl font-bold text-gray-900 mb-2">
        {{ service.name }}
      </h3>
      <p class="text-gray-600 mb-4">
        {{ service.description }}
      </p>
      <div class="space-y-2">
        <p class="text-sm font-semibold text-gray-700">
          Варианты длительности:
        </p>
        <div class="flex flex-wrap gap-2">
          <button
              v-for="variant in service.variants"
              :key="variant.id"
              @click="emit('select', variant.id)"
              :class="[
                            'px-4 py-2 rounded-lg font-medium transition-colors',
                            selected === variant.id
                                ? 'bg-blue-600 text-white'
                                : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
                        ]"
          >
            {{ variant.duration }} минут
          </button>
        </div>
      </div>
    </div>
  </div>
</template>