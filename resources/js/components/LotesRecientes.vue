<template>
    <div class="container mt-4">
  <h3>Lotes (≤ 18 meses)</h3>

  <table class="table table-bordered">
    <thead>
      <tr>
        <th>ID</th>
        <th>Modelo</th>
        <th>Lote</th>
        <th>Acciones</th>
      </tr>
    </thead>

    <tbody>
        <tr v-for="l in lotes" :key="l.id">
            <td>{{ l.id }}</td>
            <td>{{ l.modelo }}</td>
            <td>{{ l.lote }}</td>

            <td>
            <button class="btn btn-danger btn-sm" @click="abrirModal(l)">
                Eliminar
            </button>
            </td>
        </tr>
    </tbody>
  </table>
  <div v-if="mostrarModal" class="modal d-block" style="background: rgba(0,0,0,0.5)">
      <div class="modal-dialog">
        <div class="modal-content p-3">

          <h5>Comentario de eliminación</h5>

          <textarea v-model="comentario" class="form-control mb-2"></textarea>

          <button class="btn btn-danger me-2" @click="eliminar">
            Confirmar
          </button>

          <button class="btn btn-secondary" @click="cerrarModal">
            Cancelar
          </button>

        </div>
      </div>
    </div>

</div>


</template>

<script>

export default {
  data() {
    return {
      lotes: [],
      mostrarModal: false,
      loteSeleccionado: null,
      comentario: ''
    }
  },

  mounted() {
    this.cargarLotes()
  },

  methods: {

    async cargarLotes() {
      const res = await fetch('http://127.0.0.1:8000/api/lotes-recientes')
      this.lotes = await res.json()
    },

    abrirModal(lote){
      this.loteSeleccionado = lote
      this.mostrarModal = true
    },

    cerrarModal(){
      this.mostrarModal = false
      this.comentario = ''
    },

    async eliminar(){

      await fetch(`http://127.0.0.1:8000/api/lotes/${this.loteSeleccionado.id}`,{
        method:'DELETE',
        headers:{
          'Content-Type':'application/json'
        },
        body: JSON.stringify({
          comentario:this.comentario
        })
      })

      this.cerrarModal()
      this.cargarLotes()
    }

  }
}
</script>