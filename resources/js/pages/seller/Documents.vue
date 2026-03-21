<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/layouts/main.vue'
const props = defineProps({
  documents: Array
})

const form = useForm({
  type: '',
  file: null
})

function submit() {
  form.post('/seller/documents', {
    forceFormData: true
  })
}
</script>

<template>

<AppLayout>
<main class="main-content">
  <div class="container">
    <!-- Page Title -->
    <h2 style="font-size: 1.875rem; font-weight: bold; margin-bottom: 1.5rem;">{{ $t('docs.upload_title') }}</h2>

    <!-- Upload Form Card -->
    <div class="categories-section" style="padding: 1.5rem;">
      <form @submit.prevent="submit" class="upload-form" style="display: flex; flex-direction: column; gap: 1.5rem;">
        
        <div class="form-group" style="display: flex; flex-direction: column; gap: 0.5rem;">
          <label style="font-weight: 500; color: #374151;">{{ $t('docs.type') }}</label>
          <input
            v-model="form.type"
            type="text"
            class="input"
            :placeholder="$t('docs.type_placeholder')"
            style="padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem; width: 100%; transition: border-color 0.2s;"
            @focus="$event.target.style.borderColor = '#2563eb'"
            @blur="$event.target.style.borderColor = '#d1d5db'"
          />
        </div>

        <div class="form-group" style="display: flex; flex-direction: column; gap: 0.5rem;">
          <label style="font-weight: 500; color: #374151;">{{ $t('docs.choose_file') }}</label>
          <input
            type="file"
            class="input"
            @change="e => form.file = e.target.files[0]"
            style="padding: 0.75rem; border: 1px solid #d1d5db; border-radius: 0.5rem; font-size: 1rem; width: 100%; background-color: white; cursor: pointer;"
          />
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem; font-weight: 500;">
          {{ $t('docs.upload_btn') }}
        </button>

      </form>
    </div>

    <!-- Documents List -->
    <h3 style="font-size: 1.5rem; font-weight: bold; margin: 2rem 0 1rem;">
      {{ $t('docs.your_docs') }}
    </h3>

    <div class="categories-section" style="padding: 1.5rem; overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #f9fafb; border-bottom: 2px solid #e5e7eb;">
            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #374151;">{{ $t('docs.type') }}</th>
            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #374151;">{{ $t('docs.file') }}</th>
            <th style="padding: 1rem; text-align: left; font-weight: 600; color: #374151;">{{ $t('docs.status') }}</th>
          </tr>
        </thead>

        <tbody>
          <tr v-for="doc in documents" :key="doc.id" style="border-bottom: 1px solid #e5e7eb; transition: background-color 0.2s;" @mouseenter="$event.currentTarget.style.backgroundColor = '#f9fafb'" @mouseleave="$event.currentTarget.style.backgroundColor = 'transparent'">
            <td style="padding: 1rem; color: #111827;">{{ doc.type }}</td>
            <td style="padding: 1rem;">
              <a
                :href="`/storage/${doc.file_path}`"
                target="_blank"
                class="product-name"
                style="color: #2563eb; text-decoration: none; transition: color 0.2s;"
                @mouseenter="$event.target.style.color = '#1d4ed8'"
                @mouseleave="$event.target.style.color = '#2563eb'"
              >
                {{ $t('docs.view') }}
              </a>
            </td>
            <td style="padding: 1rem;">
              <span
                :class="[
                  'status-badge',
                  doc.status === 'pending' ? 'pending' : '',
                  doc.status === 'approved' ? 'approved' : '',
                  doc.status === 'rejected' ? 'rejected' : ''
                ]"
                :style="{
                  padding: '0.375rem 0.75rem',
                  borderRadius: '9999px',
                  fontSize: '0.875rem',
                  fontWeight: '500',
                  display: 'inline-block',
                  backgroundColor: doc.status === 'pending' ? '#fef3c7' : (doc.status === 'approved' ? '#d1fae5' : (doc.status === 'rejected' ? '#fee2e2' : '#f3f4f6')),
                  color: doc.status === 'pending' ? '#92400e' : (doc.status === 'approved' ? '#065f46' : (doc.status === 'rejected' ? '#991b1b' : '#374151'))
                }"
              >
                {{ $t(`docs.${doc.status}`) }}
              </span>
            </td>
          </tr>
          
          <!-- Empty state -->
          <tr v-if="documents.length === 0">
            <td colspan="3" style="padding: 3rem; text-align: center; color: #6b7280;">
              {{ $t('docs.no_documents') }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</main>
</AppLayout>   
</template>