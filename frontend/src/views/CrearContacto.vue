<template>
  <div>
    <h2>Crear Contacto</h2>

    <form @submit.prevent="crear">
      <input v-model="nombre" placeholder="Nombre">
      <input v-model="telefono" placeholder="Teléfono">
      <input v-model="apellido" placeholder="Apellido">
      <input v-model="email" placeholder="Email">
      <input v-model="direccion" placeholder="Dirección">
      <textarea v-model="notas" placeholder="Notas"></textarea>

      <button>Guardar</button>
    </form>

    <router-link to="/agenda">Volver</router-link>
  </div>
</template>

<script setup>
import { ref } from "vue";
import { api } from "../services/api";

const nombre = ref("");
const apellido = ref("");
const telefono = ref("");
const email = ref("");
const direccion = ref("");
const notas = ref("");

async function crear() {
  await api().post("/contactos/crear.php", {
    nombre: nombre.value,
    apellido: apellido.value,
    telefono: telefono.value,
    email: email.value,
    direccion: direccion.value,
    notas: notas.value
  });

  window.location.href = "/agenda";
}
</script>
