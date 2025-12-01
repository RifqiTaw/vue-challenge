<script setup>
import { ref } from "vue";
import axios from "axios";

const city = ref("");
const weather = ref(null);

const getWeather = async () => {
    const response = await axios.post("/weather", { city: city.value });
    weather.value = response.data;
};
</script>

<template>
    <div
        class="min-h-screen flex flex-col items-center justify-center p-6 bg-gray-100"
    >
        <h1 class="text-2xl font-bold mb-4">Weather App</h1>

        <input
            v-model="city"
            placeholder="Enter city name"
            class="border p-2 rounded mb-4"
        />

        <button
            @click="getWeather"
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            Check Weather
        </button>

        <div v-if="weather" class="mt-6 p-4 rounded bg-white shadow">
            <h2 class="text-xl font-semibold">{{ weather.name }}</h2>
            <p>Temperature: {{ weather.main.temp }} °C</p>
            <p>Condition: {{ weather.weather[0].description }}</p>
        </div>
    </div>
</template>
