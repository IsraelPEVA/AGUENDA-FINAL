await api().post(`/contactos/actualizar.php?id=${id}`, {
  nombre: nombre.value,
  apellido: apellido.value,
  telefono: telefono.value,
  email: email.value,
  direccion: direccion.value,
  notas: notas.value
});
