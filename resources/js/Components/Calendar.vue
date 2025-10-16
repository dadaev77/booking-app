<script setup>
import { ref, computed } from 'vue';

const props = defineProps({
  selectedDate: String,
});

const emit = defineEmits(['select']);

// Получаем текущую дату
const today = new Date();
const currentWeekStart = ref(getWeekStart(today));

function getWeekStart(date) {
  const d = new Date(date);
  const day = d.getDay();
  const diff = d.getDate() - day + (day === 0 ? -6 : 1); // Понедельник как начало недели
  return new Date(d.setDate(diff));
}

const weekDays = computed(() => {
  const days = [];
  const start = new Date(currentWeekStart.value);

  for (let i = 0; i < 7; i++) {
    const date = new Date(start);
    date.setDate(start.getDate() + i);

    const isSunday = date.getDay() === 0;
    const todayStart = new Date(today);
    todayStart.setHours(0, 0, 0, 0);
    const isPast = date < todayStart;

    // Форматируем дату в YYYY-MM-DD
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const dateStr = `${year}-${month}-${day}`;

    days.push({
      date: date,
      dateStr: dateStr,
      dayName: date.toLocaleDateString('ru-RU', { weekday: 'short' }),
      dayNumber: date.getDate(),
      monthName: date.toLocaleDateString('ru-RU', { month: 'short' }),
      isSunday: isSunday,
      isPast: isPast,
      isDisabled: isSunday || isPast,
    });
  }

  return days;
});

function prevWeek() {
  const newStart = new Date(currentWeekStart.value);
  newStart.setDate(newStart.getDate() - 7);
  currentWeekStart.value = newStart;
}

function nextWeek() {
  const newStart = new Date(currentWeekStart.value);
  newStart.setDate(newStart.getDate() + 7);
  currentWeekStart.value = newStart;
}

function selectDate(day) {
  if (!day.isDisabled) {
    emit('select', day.dateStr);
  }
}

// Функция для проверки, выбрана ли дата
function isSelected(dateStr) {
  return props.selectedDate === dateStr;
}
</script>

<template>
  <div class="bg-white rounded-lg shadow-md p-6">
    <!-- Навигация по неделям -->
    <div class="flex items-center justify-between mb-6">
      <button
          @click="prevWeek"
          class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
      </button>

      <h3 class="text-lg font-semibold text-gray-800">
        {{ weekDays[0].monthName }} {{ weekDays[0].date.getFullYear() }}
      </h3>

      <button
          @click="nextWeek"
          class="p-2 rounded-lg hover:bg-gray-100 transition-colors"
      >
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
      </button>
    </div>

    <!-- Дни недели -->
    <div class="grid grid-cols-7 gap-2">
      <div
          v-for="day in weekDays"
          :key="day.dateStr"
          @click="selectDate(day)"
          :class="[
                    'text-center p-4 rounded-lg transition-all',
                    // Состояния (порядок важен!)
                    {
                        // Отключенные дни
                        'bg-gray-100 text-gray-400 cursor-not-allowed': day.isDisabled,

                        // Активные дни (не выбранные)
                        'bg-gray-50 hover:bg-blue-50 hover:shadow-md cursor-pointer': !day.isDisabled && !isSelected(day.dateStr),

                        // Выбранный день (приоритет выше всего)
                        'bg-blue-600 text-white hover:bg-blue-700 ring-2 ring-blue-400 shadow-lg': isSelected(day.dateStr),
                    }
                ]"
      >
        <div :class="[
                    'text-xs font-medium uppercase mb-1',
                    isSelected(day.dateStr) ? 'text-blue-100' : ''
                ]">
          {{ day.dayName }}
        </div>
        <div class="text-2xl font-bold">
          {{ day.dayNumber }}
        </div>
        <div v-if="day.isSunday" class="text-xs mt-1">
          Выходной
        </div>
      </div>
    </div>

    <!-- Debug info  -->
<!--    <div v-if="selectedDate" class="mt-4 p-2 bg-blue-50 rounded text-sm text-blue-800 text-center">
      ✓ Выбрана дата: {{ selectedDate }}
    </div>-->
  </div>
</template>