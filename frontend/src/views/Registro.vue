<script setup>
import { ref } from "vue";
import { api } from "../services/api";

const username = ref("");
const password = ref("");
const mensaje = ref("");

async function registrar() {
  try {
    const res = await api().post("/auth/registrar.php", {
      username: username.value,
      password: password.value
    });

    mensaje.value = res.data.message;
  } catch {
    mensaje.value = "Error al registrarse";
  }
}
</script>
