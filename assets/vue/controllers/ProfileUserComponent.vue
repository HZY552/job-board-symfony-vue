<template>
  <div class="needs-validation">
    <div class="row g-3">
      <div class="col-12">
        <label for="username" class="form-label">Username</label>
        <div class="input-group has-validation">
          <span class="input-group-text">@</span>
          <input v-bind:value="user_name" type="text" class="form-control" id="username" placeholder="Username" required="">
          <div class="invalid-feedback">
            Your username is required.
          </div>
        </div>
      </div>

      <div class="col-12">
        <label for="email" class="form-label">Email</label>
        <input v-bind:value="email" type="email" class="form-control" id="email" placeholder="you@example.com" disabled>
        <div class="invalid-feedback">
          Please enter a valid email address.
        </div>
      </div>

      <div class="col-12">
        <label for="address" class="form-label">Address</label>
        <input v-bind:value="location" type="text" class="form-control" id="address" placeholder="1234 Main St" required="">
        <div class="invalid-feedback">
          Please enter your address.
        </div>
      </div>

      <div class="col-12">
        <label for="Cv" class="form-label">C.V</label>
        <input v-bind:value="cv_path" type="text" class="form-control" id="cv" placeholder="cv.pdf" required="">
        <div class="invalid-feedback">
          Please end your C.V.
        </div>
      </div>

    </div>
    <hr class="my-4">

    <button class="w-100 btn btn-primary btn-lg" type="submit">Save</button>
  </div>
</template>
<script>
  import axios from "axios";

  export default {
    data(){
      return {
        email:'',
        user_name:'',
        location:'',
        user_email:'',
        cv_path:'',
        info_user:'',
      }
    },
    mounted() {
      this.get_user();
      this.get_user_pofile();
    },
    methods:{
      async get_user(){
        try {
          const response = await axios.get('/api/get_user');

          this.email = response.data.user_email;
        }catch (error){

        }
      },
      async get_user_pofile(){
        try {
          const response = await axios.get('/api/get_user_profile');

          this.user_name = response.data.username;
          this.info_user = response.data.info_user;
          this.cv_path = response.data.cv_path;
          this.location = response.data.location;

        }catch (error){

        }
      }
    }
  }
</script>