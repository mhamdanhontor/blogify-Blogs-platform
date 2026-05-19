import { createRouter, createWebHistory } from "vue-router";

import AdminLogin from "../views/AdminLogin.vue";
import AdminDashboard from "../views/AdminDashboard.vue";
import CreatePost from "../views/CreatePost.vue";
import Home from "../views/Home.vue";
import PostDetail from "../views/PostDetail.vue";
import Register from "../views/Register.vue";
import UserLogin from "../views/UserLogin.vue";
const routes = [
   { path: "/",
  component: Home },
  {
    path: "/admin",
    component: AdminLogin,
  },
  {
    path: "/dashboard",
    component: AdminDashboard,
  },
  { path: "/create", component: CreatePost },
  { path: "/post/:id", component: PostDetail },
  { path: "/register", component: Register },
{ path: "/login", component: UserLogin },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;