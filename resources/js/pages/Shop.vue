<script setup lang="ts">
import AppLayout from '../layouts/main.vue'
import CategoryFilters from '../components/mycategories.vue'
import ProductGrid from '../components/myproduct.vue'
import search from '../components/mysearchbar.vue'
import { ref, computed } from 'vue'
import type { Product } from '../types/Product'
import HeroSection from '../components/mybanner.vue'
const props = defineProps<{ products: Product[] }>()

const category = ref('all')

const filtered = computed(() =>
  category.value === 'all'
    ? props.products
    : props.products.filter(p => p.category === category.value)
)

import { usePage } from '@inertiajs/vue3'

const page = usePage()

</script>

<template>
  <AppLayout>           
    <main class="main-content">      
      <div class="container">                
         <CategoryFilters :active="category" @change="category = $event" />
        <ProductGrid :products="filtered" />   
 
      </div> 
    </main>
  </AppLayout>
</template>