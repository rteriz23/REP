import axios from 'axios';
import AsyncStorage from '@react-native-async-storage/async-storage';

// In emulator, localhost points to the emulator itself.
// 10.0.2.2 is the alias for your host machine's localhost (Laravel server) in Android Studio emulator.
const BASE_URL = 'http://10.0.2.2:8000/api';

const api = axios.create({
    baseURL: BASE_URL,
    headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    },
});

api.interceptors.request.use(async (config) => {
    const token = await AsyncStorage.getItem('userToken');
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

export default api;
