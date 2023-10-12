<template>
  <section class="py-5 text-center container">
    <div class="row py-lg-5">
      <div class="col-md-8 mx-auto">
        <h1 class="fw-light"></h1>
        <p class="lead text-body-secondary display-6 mb-4">Trouvez le job qui vous convient vraiment.</p>
        <div class="input-group mb-3">
          <input v-model="key" type="text" class="form-control" placeholder="Rechercher emplois, mots clés, entreprises" aria-label="Rechercher emplois, mots clés, entreprises" aria-describedby="basic-addon2">
          <input type="text" class="form-control" placeholder="Saisir un lieu ou “télétravail" aria-label="Saisir un lieu ou “télétravail" aria-describedby="basic-addon2">
          <div class="input-group-append">
            <button class="btn btn-outline-secondary" type="button" @click="get_id">Rechercher</button>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
  import axios from "axios";

  export default {
    data(){
      return {
        key: '',
        data: ''
      }
    },
    methods:{
      async find(){
        try {
          const response = await axios.get('/api/job_categories?key=' + this.key);

          console.log(response.data["id"]);
          console.log(response.data["categorie"]);

        }catch (error){
          console.log(error);
        }
      },

    }
  }
</script>