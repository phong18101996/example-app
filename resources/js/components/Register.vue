<template>
  <section class="login-content">
    <div class="container">
      <div class="row align-items-center justify-content-center height-self-center">
        <div class="col-lg-8">
          <div class="card auth-card">
            <div class="card-body p-0">
              <div class="d-flex align-items-center auth-content">

                <!-- LEFT -->
                <div class="col-lg-6 bg-primary content-left">
                  <div class="p-3">
                    <h2 class="mb-2 text-white">Sign Up</h2>

                    <form @submit.prevent="submitRegister">
                      <div class="row flex flex-col gap-3">

                        <div class="col-12 mb-2">
                          <label class="text-white mb-2">Name</label>
                          <input v-model="name" type="text" class="form-control" placeholder="Your name">
                        </div>

                        <div class="col-12 mb-2">
                          <label class="text-white mb-2">Email</label>
                          <input v-model="email" type="email" class="form-control" placeholder="Email address">
                        </div>

                        <div class="col-12 mb-2">
                          <label class="text-white mb-2">Password</label>
                          <input v-model="password" type="password" class="form-control" placeholder="Password">
                        </div>

                        <div class="col-12 mb-2">
                          <label class="text-white mb-2">Confirm Password</label>
                          <input v-model="password_confirmation" type="password" class="form-control"
                            placeholder="Confirm password">
                        </div>

                      </div>

                      <button type="submit" class="btn btn-white w-100 mt-3" :disabled="loading">
                        {{ loading ? 'Signing up...' : 'Sign Up' }}
                      </button>

                      <p class="mt-3 text-white">
                        Already have an Account?
                        <a href="/login" class="text-white text-underline">Sign In</a>
                      </p>
                    </form>
                  </div>
                </div>

                <!-- RIGHT -->
                <div class="col-lg-6 content-right">
                  <img :src="'/assets/images/login/01.png'" class="img-fluid image-right" alt="register" />
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<script>
import axios from 'axios'
import { useToast } from 'vuestic-ui'

export default {
  name: 'Register',

  setup() {
    const { init } = useToast()
    return {
      toast: init,
    }
  },

  data() {
    return {
      name: '',
      email: '',
      password: '',
      password_confirmation: '',
      loading: false,
    }
  },

  methods: {
    validateForm() {
      if (!this.name) {
        this.toast({ message: 'Name is required', color: 'danger' })
        return false
      }

      if (this.name.length < 3) {
        this.toast({ message: 'Name must be at least 3 characters', color: 'danger' })
        return false
      }

      if (!this.email) {
        this.toast({ message: 'Email is required', color: 'danger' })
        return false
      }

      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
      if (!emailRegex.test(this.email)) {
        this.toast({ message: 'Invalid email format', color: 'danger' })
        return false
      }

      if (!this.password) {
        this.toast({ message: 'Password is required', color: 'danger' })
        return false
      }

      if (this.password.length < 6) {
        this.toast({ message: 'Password must be at least 6 characters', color: 'danger' })
        return false
      }

      if (this.password !== this.password_confirmation) {
        this.toast({ message: 'Password confirmation does not match', color: 'danger' })
        return false
      }

      return true
    },

    async submitRegister() {
      if (!this.validateForm()) return

      this.loading = true

      try {
        await axios.post('/register', {
          name: this.name,
          email: this.email,
          password: this.password,
          password_confirmation: this.password_confirmation,
        })

        this.toast({
          message: 'Registration successful! Please login.',
          color: 'success',
        })

        setTimeout(() => {
          window.location = '/login'
        }, 800)

      } catch (error) {
        if (error.response && error.response.status === 422) {
          const errors = error.response.data.errors
          Object.values(errors).forEach(messages => {
            this.toast({
              message: messages[0],
              color: 'danger',
            })
          })
        } else {
          this.toast({
            message: 'Registration failed. Please try again.',
            color: 'danger',
          })
        }
      } finally {
        this.loading = false
      }
    }
  }
}
</script>

<style scoped>
.auth-card {
  border-radius: 12px;
  overflow: hidden;
}

.content-left {
  min-height: 100%;
}

.image-right {
  max-height: 420px;
  object-fit: contain;
}
</style>
