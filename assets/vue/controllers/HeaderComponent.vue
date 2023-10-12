<template>
  <div class="container">
    <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-lg-start">
      <a href="/" class="d-flex align-items-center mb-2 mb-lg-0 link-body-emphasis text-decoration-none">
        <img src="images/logo.jpeg" width="40" height="32" aria-label="Bootstrap" alt="">
      </a>
      <ul class="nav col-12 col-lg-auto me-lg-auto mb-2 justify-content-center mb-md-0">
        <li><a href="/about_us" class="nav-link px-2 link-secondary">About us</a></li>
      </ul>
      <div class="dropdown text-end" v-if="user_email">
        <a href="#" class="d-block link-body-emphasis text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
          <img src="https://github.com/mdo.png" alt="mdo" width="32" height="32" class="rounded-circle">
        </a>
        <ul class="dropdown-menu text-small">
          <li><a class="dropdown-item" href="#">New project...</a></li>
          <li><a class="dropdown-item" href="#">Settings</a></li>
          <li><a class="dropdown-item" href="#">Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="#">Sign out</a></li>
        </ul>
      </div>
      <div class="col-md-3 text-end" v-else>
        <button type="button" class="btn btn-outline-primary me-2" @click="ChangeRouteLogin">Login</button>
        <button type="button" class="btn btn-primary" @click="ChangeRouteRegister">Sign-up</button>
      </div>
    </div>
  </div>
</template>
<script>
import axios from "axios";
export default {
  components: {

  },
  data(){
    return {
      user_email: '',
    }
  },
  mounted() {
    this.GetUser();
  },
  methods:{
    async GetUser(){
      try {
        const response = await axios.get('/api/get_user');
        this.user_email = response.data.user_email
      }catch (error){
        console.log(error);
      }
    },
    GetCookieByName(cookie_name){
      let match = document.cookie.match(new RegExp('(^| )' + cookie_name + '=([^;]+)'));
      if (match) return match[2];
    },
    DeleteCookieByName(cookie_name){
      document.cookie = cookie_name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
    },
    ChangeRouteLogin(){
      window.location.href = "/login";
    },
    ChangeRouteRegister(){
      window.location.href = "/register";
    }
  }
};
</script>