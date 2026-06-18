import axios from "axios";

const api = axios.create({
    'baseURL': 'http://localhost:8000/',
    'timeout': 5000,
    'headers': {
        "Content-Type": 'application/json',
        'Accept': 'application/json'
    }
});


api.interceptors.response.use(
  (response) => {
    return response;
  },
  (error) => {
    if (error.response) {
      console.error(`Server Error: ${error.response.status}`, error.response.data);
    } else if (error.request) {
      console.error('Network Error: No response received from server');
    } else {
      console.error('Application Error:', error.message);
    }

    return Promise.reject(error);
  }
);

export default api;