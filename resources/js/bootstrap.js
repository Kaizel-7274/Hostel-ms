import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Echo configuration (if needed)
// import Echo from 'laravel-echo';
// window.Pusher = require('pusher-js');
