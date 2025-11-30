<template>
  <div>
    <h2>Mi Perfil</h2>

    <p><strong>Usuario:</strong> {{ usuario.nombre_de_usuario }}</p>
    <p><strong>Registrado:</strong> {{ usuario.fecha_registro }}</p>

    <router-link to="/agenda">Volver</router-link>
  </div>
</template>

<script setup>
import { useAuthStore } from "../stores/auth";

const auth = useAuthStore();
const usuario = auth.usuario;
</script>
