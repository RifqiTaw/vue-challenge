<script setup lang="ts">
import { ref, Ref } from "vue";
import axios from "axios";

interface WeatherResponse {
    name: string;
    main: {
        temp: number;
    };
    weather: {
        description: string;
        icon: string;
    }[];
    cod?: string | number;
}

const city: Ref<string> = ref("");
const weather: Ref<WeatherResponse | null> = ref(null);
const loading: Ref<boolean> = ref(false);
const error: Ref<string> = ref("");

const getWeather = async (): Promise<void> => {
    error.value = "";
    weather.value = null;

    if (!city.value.trim()) {
        error.value = "City name cannot be empty.";
        return;
    }

    loading.value = true;

    try {
        const response = await axios.post<WeatherResponse>("/weather", {
            city: city.value,
        });

        if (!response.data || response.data.cod === "404") {
            error.value = "City not found. Try another name.";
        } else {
            weather.value = response.data;
        }
    } catch (err) {
        error.value = "Unable to fetch weather data. Please try again.";
    } finally {
        loading.value = false;
    }
};

const getIcon = (): string => {
    if (!weather.value) return "";
    return `http://openweathermap.org/img/wn/${weather.value.weather[0].icon}@4x.png`;
};
</script>

<template>
    <div
        class="min-h-screen flex flex-col items-center justify-center p-6 bg-gradient-to-br from-blue-400 to-indigo-700"
    >
        <div
            class="bg-white/20 backdrop-blur-lg shadow-xl rounded-2xl p-8 max-w-md w-full text-center text-white"
        >
            <h1 class="text-3xl font-bold mb-6 tracking-wide">
                Weather Finder
            </h1>

            <input
                v-model="city"
                placeholder="Enter city name"
                class="w-full p-3 rounded-xl text-gray-900 mb-4 outline-none focus:ring-4 focus:ring-yellow-300"
            />

            <button
                @click="getWeather"
                class="w-full bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-semibold py-3 rounded-xl transition"
            >
                <span v-if="!loading">Check Weather</span>
                <span v-else>Loading...</span>
            </button>

            <!-- ERROR MESSAGE -->
            <p v-if="error" class="text-red-200 font-semibold mt-4">
                {{ error }}
            </p>

            <!-- WEATHER RESULT CARD -->
            <div
                v-if="weather"
                class="mt-6 bg-white/30 rounded-2xl p-6 shadow-md text-gray-900"
            >
                <img :src="getIcon()" alt="Weather Icon" class="mx-auto mb-2" />

                <h2 class="text-2xl font-bold text-center">
                    {{ weather.name }}
                </h2>
                <p class="text-center text-xl mt-2 font-semibold">
                    {{ weather.main.temp }} °C
                </p>
                <p class="text-center capitalize text-lg mt-1">
                    {{ weather.weather[0].description }}
                </p>
            </div>
        </div>
    </div>
</template>
