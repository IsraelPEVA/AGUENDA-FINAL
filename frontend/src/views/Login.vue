<script setup>
import { ref } from "vue";
import { useAuthStore } from "../stores/auth";
import { api } from "../services/api";

const username = ref("");
const password = ref("");
const error = ref("");
const auth = useAuthStore();

async function login() {
  try {
    const res = await api().post("/auth/login.php", {
      username: username.value,
      password: password.value
    });

    if (res.data.success) {
      auth.login(res.data.token, res.data.usuario);
      window.location.href = "/agenda";
    } else {
      error.value = res.data.message;
    }
  } catch {
    error.value = "Error al iniciar sesión";
  }
}
</script>
