<script setup lang="ts">
import type { Product } from '../types/Product'
import { useCart } from '../composables/usercart'

const props = defineProps<{
  open: boolean
  product: Product | null
}>()

defineEmits(['close'])

const { add } = useCart()
</script>

<template>
  <div class="modal" :class="{ active: open }">
    <div class="modal-content">
      <button class="close-modal" @click="$emit('close')">X</button>

      <div class="modal-body" v-if="product">
        <div style="display: grid; gap: 1.5rem;">

          <img :src="`/img/${product.image}`"             
                   alt="Product Image" 
            style="width: 100%; border-radius: 0.5rem;"
          />
          <div>
            <h2 style="font-size: 2rem; margin: 0.5rem 0;">
              {{ product.name }}
            </h2>
            <p style="color: #4b5563; line-height: 1.6;">
              {{ product.description }}
            </p>
            <p v-if="product?.seller" style="color: #4b5563; line-height: 1.6;">
             Localisation: {{ product.seller.location }}
            </p>
            <div style="font-size: 2rem; color: #111827; margin: 1rem 0;">
              Fcfa {{ product.price }}
            </div>

            <button class="btn btn-primary" @click="$emit('close'), add(product)">
              {{ $t('app.add_to_cart') }}
            </button>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>