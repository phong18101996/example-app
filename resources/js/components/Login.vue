<template>
    <section class="login-content">
        <div class="container">
            <div
                class="row align-items-center justify-content-center height-self-center"
            >
                <div class="col-lg-8">
                    <div class="card auth-card">
                        <div class="card-body p-0">
                            <div class="d-flex align-items-center auth-content">
                                <!-- LEFT -->
                                <div class="col-lg-6 bg-primary content-left">
                                    <div class="p-3">
                                        <h2 class="mb-2 text-white">Sign In</h2>
                                        <p class="text-white mb-4">
                                            Login to stay connected.
                                        </p>

                                        <form
                                            @submit.prevent="submitLogin"
                                            novalidate
                                        >
                                            <div class="row">
                                                <div class="col-lg-12 mb-2">
                                                    <label
                                                        class="text-white mb-2"
                                                        >Email</label
                                                    >
                                                    <input
                                                        v-model="email"
                                                        type="email"
                                                        class="form-control"
                                                        placeholder="Email"
                                                    />
                                                </div>

                                                <div class="col-lg-12 mb-2">
                                                    <label
                                                        class="text-white mb-2"
                                                        >Password</label
                                                    >
                                                    <input
                                                        v-model="password"
                                                        type="password"
                                                        class="form-control"
                                                        placeholder="Password"
                                                    />
                                                </div>

                                                <div
                                                    v-if="errorMessage"
                                                    class="col-lg-12 mb-2"
                                                >
                                                    <div
                                                        class="alert alert-danger"
                                                    >
                                                        {{ errorMessage }}
                                                    </div>
                                                </div>
                                            </div>

                                            <button
                                                type="submit"
                                                class="btn btn-white w-100 mt-3"
                                            >
                                                Sign In
                                            </button>

                                            <p class="mt-3 text-white">
                                                Create an Account
                                                <a
                                                    href="/register"
                                                    class="text-white text-underline"
                                                    >Sign Up</a
                                                >
                                            </p>
                                        </form>
                                    </div>
                                </div>

                                <!-- RIGHT -->
                                <div class="col-lg-6 content-right">
                                    <img
                                        :src="'/assets/images/login/01.png'"
                                        class="img-fluid image-right"
                                        alt="login"
                                    />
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
import axios from "axios";

export default {
    name: "Login",
    data() {
        return {
            email: "",
            password: "",
            errorMessage: null,
        };
    },
    methods: {
        async submitLogin() {
            this.errorMessage = null;
            try {
                const res = await axios.post(
                    "/login",
                    {
                        email: this.email,
                        password: this.password,
                    },
                    {
                        headers: { Accept: "application/json" },
                    }
                );

                const me = await axios.get("/api/me");

                localStorage.setItem("user", JSON.stringify(me.data));
                localStorage.setItem(
                    "permissions",
                    JSON.stringify(me.data.permissions)
                );

                // router.push("/tasks");

                window.location.href = "/dashboard";
            } catch (error) {
                if (error.response && error.response.data) {
                    if (error.response.data.errors) {
                        const errs = error.response.data.errors;
                        this.errorMessage = Object.values(errs)
                            .flat()
                            .join(", ");
                    } else if (error.response.data.message) {
                        this.errorMessage = error.response.data.message;
                    }
                } else {
                    this.errorMessage = "Login failed. Please try again.";
                }

                console.log(
                    "Login error:",
                    error.response ? error.response.data : error
                );
            }
        },
    },
};
</script>
