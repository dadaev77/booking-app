<script setup>
import { ref, computed } from 'vue';
import ServiceCard from '@/Components/ServiceCard.vue';
import Calendar from '@/Components/Calendar.vue';
import TimeSlots from '@/Components/TimeSlots.vue';
import BookingModal from '@/Components/BookingModal.vue';

const props = defineProps({
  services: Array,
});

const selectedService = ref(null);
const selectedServiceData = ref(null);
const selectedDate = ref(null);
const selectedTime = ref(null);
const showBookingModal = ref(false);

const handleServiceSelect = (serviceId) => {
  selectedService.value = serviceId;

  // Находим полную информацию о выбранной услуге
  props.services.forEach(service => {
    const variant = service.variants.find(v => v.id === serviceId);
    if (variant) {
      selectedServiceData.value = {
        id: variant.id,
        name: service.name,
        duration: variant.duration,
      };
    }
  });

  selectedDate.value = null;
  selectedTime.value = null;
};

const handleDateSelect = (date) => {
  selectedDate.value = date;
  selectedTime.value = null;
};

const handleTimeSelect = (time) => {
  selectedTime.value = time;
};

const handleBookingSuccess = () => {
  showBookingModal.value = false;
  selectedService.value = null;
  selectedServiceData.value = null;
  selectedDate.value = null;
  selectedTime.value = null;
};
</script>

<template>
  <div class="min-h-screen bg-gray-100 pb-24"> <!-- увеличили нижний отступ -->
    <!-- Header -->
    <header class="bg-white shadow">
      <div class="max-w-7xl mx-auto py-4 px-4"> <!-- py-6 -> py-4 -->
        <h1 class="text-2xl font-bold text-gray-900"> <!-- text-3xl -> text-2xl -->
          Система бронирования услуг
        </h1>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto py-4 px-4"> <!-- py-8 -> py-4 -->
      <!-- Шаг 1: Выбор услуги -->
      <section class="mb-4"> <!-- mb-8 -> mb-4 -->
        <h2 class="text-xl font-semibold text-gray-800 mb-2"> <!-- text-2xl -> text-xl, mb-4 -> mb-2 -->
          Шаг 1: Выберите услугу
        </h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4"> <!-- gap-6 -> gap-4  -->
          <ServiceCard
              v-for="service in services"
              :key="service.name"
              :service="service"
              :selected="selectedService"
              @select="handleServiceSelect"
          />
        </div>
      </section>

      <!-- Шаг 2: Выбор даты -->
      <section v-if="selectedService" class="mb-4"> <!-- mb-8 -> mb-4 -->
        <h2 class="text-xl font-semibold text-gray-800 mb-2"> <!-- text-2xl -> text-xl, mb-4 -> mb-2 -->
          Шаг 2: Выберите дату
        </h2>
        <Calendar
            :selected-date="selectedDate"
            @select="handleDateSelect"
        />
      </section>

      <!-- Шаг 3: Выбор времени -->
      <section v-if="selectedService && selectedDate" class="mb-4"> <!-- mb-8 -> mb-4 -->
        <h2 class="text-xl font-semibold text-gray-800 mb-2"> <!-- text-2xl -> text-xl, mb-4 -> mb-2 -->
          Шаг 3: Выберите время
        </h2>
        <TimeSlots
            :service-id="selectedService"
            :date="selectedDate"
            :selected-time="selectedTime"
            @select="handleTimeSelect"
            @book="showBookingModal = true"
        />
      </section>
    </main>

    <!-- Модальное окно бронирования -->
    <BookingModal
        v-if="showBookingModal"
        :service="selectedServiceData"
        :date="selectedDate"
        :time="selectedTime"
        @close="showBookingModal = false"
        @success="handleBookingSuccess"
    />
  </div>
</template>