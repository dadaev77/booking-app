<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import axios from 'axios';

const props = defineProps({
  service: Object, // { id, name, duration }
  date: String,
  time: String,
});

// Добавьте это для отладки
console.log('Modal props:', {
  service: props.service,
  date: props.date,
  time: props.time
});

const emit = defineEmits(['close', 'success']);

const form = ref({
  client_name: '',
  client_phone: '',
});

const loading = ref(false);
const success = ref(false);
const errors = ref({});
const bookingData = ref(null);

// Вычисляем время окончания (только длительность услуги, без +30 мин для клиента)
const endTime = computed(() => {
  if (!props.time || !props.service) return '';

  const [hours, minutes] = props.time.split(':').map(Number);
  const totalMinutes = props.service.duration; // Только длительность услуги

  const endHours = Math.floor((hours * 60 + minutes + totalMinutes) / 60);
  const endMinutes = (hours * 60 + minutes + totalMinutes) % 60;

  return `${String(endHours).padStart(2, '0')}:${String(endMinutes).padStart(2, '0')}`;
});

// Форматируем дату для отображения
const formattedDate = computed(() => {
  if (!props.date) return '';
  const date = new Date(props.date);
  return date.toLocaleDateString('ru-RU', {
    day: 'numeric',
    month: 'long',
    year: 'numeric',
    weekday: 'long'
  });
});

async function submitBooking() {
  console.log('Submit booking called'); // DEBUG
  console.log('Form data:', form.value); // DEBUG

  loading.value = true;
  errors.value = {};

  try {
    const payload = {
      service_id: props.service.id,
      client_name: form.value.client_name,
      client_phone: form.value.client_phone,
      date: props.date,
      time: props.time,
    };

    console.log('Sending payload:', payload); // DEBUG

    const response = await axios.post('/bookings', payload);

    console.log('Response:', response.data); // DEBUG

    bookingData.value = response.data.booking;
    success.value = true;

    setTimeout(() => {
      emit('success');
      router.visit('/', { preserveScroll: true });
    }, 3000);

  } catch (err) {
    console.error('Booking error:', err); // DEBUG
    console.error('Error response:', err.response); // DEBUG

    if (err.response?.data?.errors) {
      errors.value = err.response.data.errors;
    } else if (err.response?.data?.message) {
      errors.value = { general: [err.response.data.message] };
    } else {
      errors.value = { general: ['Произошла ошибка при бронировании'] };
    }
  } finally {
    loading.value = false;
  }
}
</script>

<template>
  <!-- Overlay -->
  <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <!-- Modal -->
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
      <!-- Success State -->
      <div v-if="success" class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
          <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
          </svg>
        </div>
        <h3 class="text-2xl font-bold text-gray-900 mb-4">
          Успешно забронировано!
        </h3>

        <!-- Информация о бронировании -->
        <div class="bg-green-50 rounded-lg p-4 mb-4 text-left">
          <div class="space-y-2">
            <div class="flex justify-between">
              <span class="text-sm font-medium text-gray-700">Услуга:</span>
              <span class="text-sm text-gray-900 font-semibold">{{ service.name }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-sm font-medium text-gray-700">Длительность:</span>
              <span class="text-sm text-gray-900">{{ service.duration }} минут</span>
            </div>
            <div class="flex justify-between">
              <span class="text-sm font-medium text-gray-700">Дата:</span>
              <span class="text-sm text-gray-900">{{ formattedDate }}</span>
            </div>
            <div class="flex justify-between">
              <span class="text-sm font-medium text-gray-700">Время:</span>
              <span class="text-sm text-gray-900 font-semibold">{{ time }} - {{ endTime }}</span>
            </div>
            <div class="border-t border-green-200 pt-2 mt-2">
              <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-700">Клиент:</span>
                <span class="text-sm text-gray-900">{{ form.client_name }}</span>
              </div>
              <div class="flex justify-between">
                <span class="text-sm font-medium text-gray-700">Телефон:</span>
                <span class="text-sm text-gray-900">{{ form.client_phone }}</span>
              </div>
            </div>
          </div>
        </div>

        <p class="text-gray-600 text-sm">
          Перенаправление на главную страницу через 3 секунды...
        </p>
      </div>

      <!-- Form State -->
      <div v-else>
        <div class="flex items-center justify-between mb-6">
          <h3 class="text-2xl font-bold text-gray-900">
            Бронирование
          </h3>
          <button
              @click="emit('close')"
              class="text-gray-400 hover:text-gray-600 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
          </button>
        </div>

        <!-- Информация о бронировании -->
        <div class="bg-blue-50 rounded-lg p-4 mb-6">
          <div class="flex items-start">
            <svg class="w-5 h-5 text-blue-600 mr-2 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div class="flex-1">
              <p class="text-sm font-semibold text-gray-900 mb-1">
                {{ service?.name || 'Загрузка...' }}
              </p>
              <p class="text-sm text-gray-700 mb-1">
                <span class="font-medium">Длительность:</span> {{ service?.duration || '...' }} минут
              </p>
              <p class="text-sm text-gray-700 mb-1">
                <span class="font-medium">Дата:</span> {{ formattedDate }}
              </p>
              <p class="text-sm text-gray-700">
                <span class="font-medium">Время:</span>
                <span class="font-semibold text-blue-700">{{ time }} - {{ endTime }}</span>
              </p>
            </div>
          </div>
        </div>

        <!-- Форма -->
        <form @submit.prevent="submitBooking" class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Ваше имя <span class="text-red-500">*</span>
            </label>
            <input
                v-model="form.client_name"
                type="text"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                placeholder="Иван Иванов"
            />
            <p v-if="errors.client_name" class="mt-1 text-sm text-red-600">
              {{ errors.client_name[0] }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Номер телефона <span class="text-red-500">*</span>
            </label>
            <input
                v-model="form.client_phone"
                type="tel"
                required
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                placeholder="+7 (999) 123-45-67"
            />
            <p v-if="errors.client_phone" class="mt-1 text-sm text-red-600">
              {{ errors.client_phone[0] }}
            </p>
          </div>

          <p v-if="errors.time" class="text-sm text-red-600 bg-red-50 p-3 rounded-lg">
            <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ errors.time[0] }}
          </p>

          <p v-if="errors.general" class="text-sm text-red-600 bg-red-50 p-3 rounded-lg">
            <svg class="inline w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            {{ errors.general[0] }}
          </p>

          <!-- Debug info -->
<!--          <div class="text-xs text-gray-500 bg-gray-50 p-2 rounded">
            <p>Service ID: {{ service?.id }}</p>
            <p>Date: {{ date }}</p>
            <p>Time: {{ time }}</p>
          </div>-->

          <div class="flex gap-3 pt-4">
            <button
                type="button"
                @click="emit('close')"
                class="flex-1 px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
            >
              Отмена
            </button>
            <button
                type="submit"
                :disabled="loading"
                class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed font-medium"
            >
                            <span v-if="loading" class="flex items-center justify-center">
                                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Бронирование...
                            </span>
              <span v-else>Подтвердить бронирование</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>