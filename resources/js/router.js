import { createRouter, createWebHistory } from "vue-router";
import Dashboard from "./pages/Dashboard.vue";
import UsersIndex from './components/UsersIndex.vue'

export default createRouter({
    history: createWebHistory(),
    routes: [
        {
            path: "/dashboard",
            name: "dashboard",
            component: Dashboard
        },
        { path: '/users', component: UsersIndex },
    ]
});
