<script setup lang="ts">
import { ref } from 'vue'
import { router } from '@inertiajs/vue3'

const props = defineProps<{ active: string }>()
const emit = defineEmits(['change'])

const search = ref('')

// Handle Category Clicks
const selectCategory = (category: string) => {
  emit('change', category)

  if (category === 'all') {
    // 1. Clear the local search input
    search.value = ''
    
    // 2. Navigate to the page without search parameters
    router.get('/search', {}, { 
      preserveState: false, // Set to false to fully reset the component state
      replace: true 
    })
  } else {
    // Navigate with the category if your backend supports ?category=
    router.get('/', { category: category }, { preserveState: true })
  }
}

const submitSearch = () => {
  emit('change', 'all') // Default back to 'All' when searching manually
  
  router.get('/search', { search: search.value }, {
    preserveState: true,
    replace: true,
  })
}
</script>

<template>






  <div class="categories-section">
<!-- Clean Search Bar -->

 <form @submit.prevent="submitSearch" class="search-container">
      <div class="search-input-wrapper">
        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
        </svg>
        <input 
          v-model="search" 
          type="text" 
          placeholder="Search for products..." 
          class="search-input"
        />
      </div>
      <button type="submit" class="btn btn-primary search-btn">Search</button>
      
    </form>
   
    <div class="category-filters">
      <button
        v-for="c in ['all','electronics','fashion','sports','home','accessories']"
        :key="c"
        class="category-filter"
        :class="{ active: active === c }"
        @click="selectCategory(c)" 
      >
        {{ c.charAt(0).toUpperCase() + c.slice(1) }}
      </button>
    </div>
  </div>
</template>
<style>
/* Search Bar Specific Styles */
.sticky-wrapper {
    position: sticky;
    top: 0;
    z-index: 50;
    background-color: #b2e0df; /* Match the page background */
    padding-top: 10px;        /* Spacing from very top edge */
    display: flex;
    justify-content: center;   /* Keeps the bar centered */
    width: 100%;
}

.search-container {
    /* Keep your existing search bar styles here */
    display: flex;
    transition: 0.8s;
}

.search-input-wrapper {
    position: relative;
    flex: 1;
    display: flex;
    align-items: center;
}

.search-icon {
    position: absolute;
    left: 0.75rem;
    width: 1.25rem;
    height: 1.25rem;
    color: #9ca3af;
    pointer-events: none;
}

.search-input {
    width: 100%;
    padding: 0.75rem 1rem 0.75rem 2.5rem; /* Left padding space for icon */
    border: 1px solid #e5e7eb;
    border-radius: 0.5rem;
    font-size: 0.875rem;
    transition: all 0.2s;
    outline: none;
}

.search-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    background-color: white;
}

.search-btn {
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    white-space: nowrap;
}

/* Responsive adjustment for small screens */
@media (max-width: 640px) {
    .search-container {
        flex-direction: column;
    }
    
    .search-btn {
        width: 100%;
    }
}





</style>