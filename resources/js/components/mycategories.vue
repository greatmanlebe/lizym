<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

defineProps<{ active: string }>()
const emit = defineEmits(['change'])

const search = ref('')

const categories = [
  'all',
  'electronics',
  'fashion',
  'sports',
  'home',
  'accessories',
]

const selectCategory = (category: string) => {
  emit('change', category)

  if (category === 'all') {
    search.value = ''

    router.get('/search', {}, {
      preserveState: false,
      replace: true,
    })
  } else {
    router.get('/', { category }, {
      preserveState: true,
      replace: true,
    })
  }
}

const submitSearch = () => {
  emit('change', 'all')

  router.get('/search', {
    search: search.value,
  }, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>
  <section class="categories-section">

    <!-- SEARCH BAR -->
    <form @submit.prevent="submitSearch" class="search-container">
      
      <div class="search-input-wrapper">
        <svg
          class="search-icon"
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke="currentColor"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
          />
        </svg>

        <input
          v-model="search"
          type="text"
          placeholder="Search products..."
          class="search-input"
        />
      </div>

      <button type="submit" class="search-btn">
        Search
      </button>

    </form>

    <!-- CATEGORY FILTERS -->
    <div class="category-filters">
      <button
        v-for="c in categories"
        :key="c"
        @click="selectCategory(c)"
        class="category-filter"
        :class="{ active: active === c }"
      >
        {{ c.charAt(0).toUpperCase() + c.slice(1) }}
      </button>
    </div>

  </section>
</template>

<style scoped>

/* SECTION */


/* SEARCH */

.search-container {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  width: 100%;
  margin-bottom: 0.5cm;
}

.search-input-wrapper {
  position: relative;
  flex: 1;
}

.search-icon {
  position: absolute;
  top: 50%;
  left: 1rem;
  transform: translateY(-50%);
  width: 1.1rem;
  height: 1.1rem;
  color: #9ca3af;
  pointer-events: none;
}

.search-input {
  width: 100%;
  height: 50px;
  padding: 0 1rem 0 2.8rem;
  border: 1px solid #e5e7eb;
  border-radius: 14px;
  background: #ffffff;
  font-size: 0.95rem;
  transition: all 0.25s ease;
  outline: none;
}

.search-input:focus {
  border-color: #2563eb;
  box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
}

.search-btn {
  height: 50px;
  padding: 0 1.5rem;
  border: none;
  border-radius: 14px;
  background: #2563eb;
  color: white;
  font-weight: 600;
  cursor: pointer;
  transition: 0.25s ease;
  white-space: nowrap;
}

.search-btn:hover {
  background: #1d4ed8;
  transform: translateY(-1px);
}

/* CATEGORY FILTERS */

.category-filters {
  display: flex;
  gap: 0.75rem;
  overflow-x: auto;
  scrollbar-width: none;
  padding-bottom: 0.25rem;
}

.category-filters::-webkit-scrollbar {
  display: none;
}

.category-filter {
  border: 1px solid #e5e7eb;
  background: white;
  color: #374151;
  padding: 0.7rem 1.1rem;
  border-radius: 999px;
  font-size: 0.9rem;
  font-weight: 500;
  cursor: pointer;
  transition: all 0.25s ease;
  white-space: nowrap;
  flex-shrink: 0;
}

.category-filter:hover {
  background: #f3f4f6;
  transform: translateY(-1px);
}

.category-filter.active {
  background: #2563eb;
  color: white;
  border-color: #2563eb;
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
}

/* RESPONSIVE */

@media (max-width: 768px) {

  .category-filters {
    gap: 0.5rem;
  }

  .category-filter {
    padding: 0.65rem 1rem;
    font-size: 0.85rem;
  }
}

</style>