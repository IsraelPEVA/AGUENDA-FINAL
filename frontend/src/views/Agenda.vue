async function eliminar(id) {
  await api().post(`/contactos/eliminar.php?id=${id}`);
  cargar();
}
