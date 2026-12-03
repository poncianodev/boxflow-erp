import { createApp } from "vue";
import AppExample from "./components/AppExample.vue";

const mountElement = document.getElementById("app");

if (mountElement) {
    createApp(AppExample).mount(mountElement);
}
