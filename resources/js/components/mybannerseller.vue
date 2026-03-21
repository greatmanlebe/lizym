<template>
  <section class="hero">
    <div class="container">

      <h1>{{ seller.slug }} {{ $t('app.shop') }}</h1>
      <p>{{ $t('app.Welcome to Lizym') }}</p>

    </div>
  </section>
</template>

<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'
const page = usePage()
//const seller = page.props.seller
const seller = usePage().props.auth.seller

</script>