  <script setup>
  import { ref } from "vue";
  import api from "../services/api";
  import { useRouter } from "vue-router";

  const email = ref("");
  const password = ref("");
  const router = useRouter();

  const login = async () => {
    try {
      const res = await api.post("/admin/login", {
        email: email.value,
        password: password.value,
      });

      localStorage.setItem("admin_token", res.data.token);

      router.push("/dashboard");
    } catch (err) {
      alert("Login failed");
    }
  };
  </script>

  <template>
    <div class="min-h-screen flex items-center justify-center bg-slate-100">
      <div class="bg-white p-8 rounded-xl shadow w-96">
        <h2 class="text-2xl font-bold mb-6 text-slate-800">
          Admin Login
        </h2>

        <input
          v-model="email"
          placeholder="Email"
          class="w-full mb-4 p-2 border rounded"
        />

        <input
          type="password"
          v-model="password"
          placeholder="Password"
          class="w-full mb-4 p-2 border rounded"
        />

        <button
          @click="login"
          class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700"
        >
          Login
        </button>
      </div>
    </div>
  </template>