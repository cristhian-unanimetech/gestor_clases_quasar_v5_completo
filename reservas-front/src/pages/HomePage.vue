<template>
  <q-page class="q-ma-lg col-2">
    <section class="home">
      <div class="items-center q-mt-lg">
        <h1 class="text-h3 text-center">Gestor de clases</h1>
        <p class="text-grey-7 q-mt-md q-mb-none text-center">
          Administra entidades, clases programadas e historial del sistema con una interfaz creada
          con componentes Quasar.
        </p>
      </div>

      <div class="grid">
        <RouterLink to="/alumnos" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Alumnos</div>
              <div class="text-grey-7 q-mt-sm">Actualizar, crear y eliminar alumnos.</div>
            </q-card-section>
          </q-card>
        </RouterLink>

        <RouterLink to="/profesores" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Profesores</div>
              <div class="text-grey-7 q-mt-sm">Actualizar, crear y eliminar profesores.</div>
            </q-card-section>
          </q-card>
        </RouterLink>

        <RouterLink to="/salas" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Salas</div>
              <div class="text-grey-7 q-mt-sm">Actualizar, crear y eliminar salas.</div>
            </q-card-section>
          </q-card>
        </RouterLink>

        <RouterLink to="/clases" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Clases</div>
              <div class="text-grey-7 q-mt-sm">Gestionar clases e inscripciones actuales</div>
            </q-card-section>
          </q-card>
        </RouterLink>

        <RouterLink to="/logs" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Logs</div>
              <div class="text-grey-7 q-mt-sm">Gestión de logs</div>
            </q-card-section>
          </q-card>
        </RouterLink>

        <RouterLink to="/dashboard" class="home-link">
          <q-card flat bordered class="nav-card">
            <q-card-section>
              <div class="text-h6">Mi información</div>
              <div class="text-grey-7 q-mt-sm">Visualiza la información de tu cuenta</div>
            </q-card-section>
          </q-card>
        </RouterLink>
      </div>
    </section>
  </q-page>
</template>

<style scoped>
.home {
  display: grid;
  gap: 24px;
}

.intro {
  max-width: 720px;
}

.grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}

.home-link {
  color: inherit;
  text-decoration: none;
}

.nav-card {
  border-radius: 18px;
  transition:
    border-color 0.2s ease,
    transform 0.2s ease;
}

.home-link:hover .nav-card {
  border-color: rgb(0, 0, 0);
  transform: translateY(-2px);
}

@media (max-width: 900px) {
  .grid {
    grid-template-columns: 1fr;
  }
}
</style>
