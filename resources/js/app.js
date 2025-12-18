import './bootstrap';
import { createApp } from 'vue';
import Login from './components/Login.vue';
import Register from './components/Register.vue';
import Dashboard from './pages/Dashboard.vue';
import UsersIndex from './components/users/UsersIndex.vue';
import ProfileIndex from './components/users/Profile.vue';
import RolesIndex from './components/roles/Index.vue';
import ProjectsIndex from './components/projects/ProjectsIndex.vue';
import TasksIndex from './components/tasks/TasksIndex.vue';
import { createVuestic } from "vuestic-ui";
import axios from "axios";
import can from '@/src/directives/can'
import "vuestic-ui/css";


const app = createApp({});

app.component('register', Register);
app.component('login', Login);
app.component('dashboard', Dashboard);
app.component('users-index', UsersIndex)
app.component('profile-index', ProfileIndex)
app.component('roles-index', RolesIndex)
app.component('projects-index', ProjectsIndex)
app.component('tasks-index', TasksIndex)

app.directive('can', can)

app.use(createVuestic()).mount('#app');


axios.defaults.withCredentials = true;

axios.interceptors.request.use(config => {
    const token = localStorage.getItem("token");
    if (token) {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});
