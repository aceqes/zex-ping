<script setup>
import { ref, reactive } from 'vue'

const form = reactive({
  uuid: '',
  battery_percent: '',
})

const status = ref(null)
const loading = ref(false)

const apiUrl = import.meta.env.VITE_API_URL || 'http://localhost:8000'

function generateUuid() {
  form.uuid = crypto.randomUUID()
}

async function handleSubmit() {
  status.value = null
  loading.value = true

  try {
    const res = await fetch(`${apiUrl}/api/ping`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
      },
      body: JSON.stringify({
        uuid: form.uuid,
        battery_percent: Number(form.battery_percent),
      }),
    })

    const data = await res.json()

    if (!res.ok) {
      const errors = data.errors
        ? Object.values(data.errors).flat().join(' ')
        : data.message || 'Request failed'
      status.value = { type: 'error', message: errors }
      return
    }

    status.value = { type: 'success', message: 'Ping sent successfully.' }
    form.uuid = ''
    form.battery_percent = ''
  } catch (err) {
    status.value = { type: 'error', message: 'Network error.' }
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <div class="container">
    <h1>Zexon Ping</h1>
    <form @submit.prevent="handleSubmit">
      <div class="field">
        <label for="uuid">UUID</label>
        <div class="uuid-row">
          <input id="uuid" v-model="form.uuid" type="text" placeholder="e.g. 23bcd985-9aa8-4381-851d-141e063441cb" required />
          <button type="button" class="btn-generate" @click="generateUuid">Generate</button>
        </div>
      </div>
      <div class="field">
        <label for="battery">Battery %</label>
        <input
          id="battery"
          v-model="form.battery_percent"
          type="number"
          min="0"
          max="100"
          placeholder="0-100"
          required
        />
      </div>
      <button type="submit" :disabled="loading">
        {{ loading ? 'Sending...' : 'Send' }}
      </button>
    </form>
    <div v-if="status" :class="['feedback', status.type]">
      {{ status.message }}
    </div>
  </div>
</template>

<style scoped>
.container {
  max-width: 400px;
  margin: 80px auto;
  font-family: system-ui, sans-serif;
}

h1 {
  margin-bottom: 1.5rem;
}

.field {
  margin-bottom: 1rem;
}

label {
  display: block;
  margin-bottom: 0.25rem;
  font-weight: 600;
}

.uuid-row {
  display: flex;
  gap: 0.5rem;
}

.uuid-row input {
  flex: 1;
}

input {
  width: 100%;
  padding: 0.5rem;
  border: 1px solid #ccc;
  border-radius: 4px;
  box-sizing: border-box;
}

.btn-generate {
  padding: 0.5rem 0.75rem;
  background: #e2e8f0;
  color: #1a1a2e;
  border: 1px solid #ccc;
  border-radius: 4px;
  cursor: pointer;
  font-size: 0.85rem;
  white-space: nowrap;
}

.btn-generate:hover {
  background: #cbd5e1;
}

button {
  padding: 0.6rem 1.5rem;
  background: #1a1a2e;
  color: #fff;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  font-size: 1rem;
}

button:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.feedback {
  margin-top: 1rem;
  padding: 0.75rem;
  border-radius: 4px;
}

.success {
  background: #d4edda;
  color: #155724;
}

.error {
  background: #f8d7da;
  color: #721c24;
}
</style>
