<script setup>
import { ref, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  serviceId: Number,
  date: String,
  selectedTime: String,
});

const emit = defineEmits(['select', 'book']);

const slots = ref([]);
const loading = ref(false);
const error = ref(null);

watch([() => props.serviceId, () => props.date], async () => {
  if (props.serviceId && props.date) {
    await loadSlots();
  }
}, { immediate: true });

async function loadSlots() {
  loading.value = true;
  error.value = null;

  try {
    const response = await axios.get(`/services/${props.serviceId}/available-slots`, {
      params: { date: props.date }
    });

    slots.value = response.data.slots;

    if (response.data.message) {
      error.value = response.data.message;
    }
  } catch (err) {
    error.value = 'Ошибка загрузки доступных слотов';
    console.error(err);
  } finally {
    loading.value = false;
  }
}

function selectTime(time) {
  emit('select', time);
}

function bookNow() {
  if (props.selectedTime) {
    emit('book');
  }
}
</script>

<template>
  <div class="bg-white rounded-lg shadow-md p-6">
    <div v-if="loading" class="text-center py-8">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <p class="mt-2 text-gray-600">Загрузка доступных слотов...</p>
    </div>

    <div v-else-if="error" class="text-center py-8">
      <p class="text-red-600">{{ error }}</p>
    </div>

    <div v-else-if="slots.length === 0" class="text-center py-8">
      <p class="text-gray-600">На выбранную дату нет доступных слотов</p>
    </div>

    <div v-else>
      <div class="grid grid-cols-4 md:grid-cols-6 gap-3 mb-6">
        <button
            v-for="slot in slots"
            :key="slot"
            @click="selectTime(slot)"
            :class="[
                        'py-3 px-4 rounded-lg font-medium transition-all',
                        selectedTime === slot
                            ? 'bg-blue-600 text-white shadow-lg scale-105'
                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                    ]"
        >
          {{ slot }}
        </button>
      </div>

      <button
          v-if="selectedTime"
          @click="bookNow"
          class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg transition-colors"
      >
        Забронировать на {{ selectedTime }}
      </button>
    </div>
  </div>
</template>